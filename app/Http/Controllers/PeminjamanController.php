<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'perpustakawan') {
            $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();
        } else {
            $peminjaman = Peminjaman::with(['user', 'buku'])->where('id_user', Auth::id())->latest()->get();
        }
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function bukuIndex()
    {
        $buku = Buku::with('jenis')->get();
        return view('buku.index', compact('buku'));
    }

    public function selectBuku()
    {
        $buku = Buku::with('jenis')->where('stok', '>', 0)->get();
        return view('peminjaman.select-buku', compact('buku'));
    }

    public function create(Request $request)
    {
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan melakukan peminjaman.');
        }

        $buku = Buku::all();
        $user = User::all();


        $selectedBuku = null;
        $selectedBukuId = null;
        if ($request->has('buku_id')) {
            $selectedBuku = Buku::with('jenis')->find($request->buku_id);
            $selectedBukuId = $request->buku_id;
        }

        return view('peminjaman.create', compact('buku', 'user', 'selectedBuku', 'selectedBukuId'));
    }

    public function store(Request $request)
    {
        // Prevent perpustakawan from creating peminjaman
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan meminjam buku.');
        }

        // normalize possible field names
        $bookId = $request->input('id_buku') ?? $request->input('buku_id');
        $peminjam = $request->input('peminjam') ?? $request->input('nama_peminjam') ?? null;

        $rawPinjam = $request->input('tgl_pinjam') ?? $request->input('tanggal_pinjam') ?? null;
        $rawKembali = $request->input('tgl_kembali') ?? $request->input('tanggal_kembali') ?? null;

        // try to parse dates (accept dd/mm/yyyy or yyyy-mm-dd)
        try {
            $tglPinjam = null;
            $tglKembali = null;
            if ($rawPinjam) {
                if (strpos($rawPinjam, '/') !== false) {
                    $tglPinjam = Carbon::createFromFormat('d/m/Y', $rawPinjam)->toDateString();
                } else {
                    $tglPinjam = Carbon::parse($rawPinjam)->toDateString();
                }
            }
            if ($rawKembali) {
                if (strpos($rawKembali, '/') !== false) {
                    $tglKembali = Carbon::createFromFormat('d/m/Y', $rawKembali)->toDateString();
                } else {
                    $tglKembali = Carbon::parse($rawKembali)->toDateString();
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['tgl_pinjam' => 'Format tanggal tidak valid. Gunakan yyyy-mm-dd atau dd/mm/yyyy.']);
        }

        // build data array for validation
        $data = [
            'peminjam' => $peminjam,
            'id_buku' => $bookId,
            'tgl_pinjam' => $tglPinjam,
            'tgl_kembali' => $tglKembali,
            'jumlah' => $request->input('jumlah'),
        ];

        $validator = Validator::make($data, [
            'peminjam' => 'required|string|max:255',
            'id_buku' => 'required',
            'tgl_pinjam' => 'required|date|before_or_equal:today',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'jumlah' => 'required|integer|min:1',
        ], [
            'tgl_pinjam.before_or_equal' => 'Tanggal pinjam tidak boleh di masa depan.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        // Validate maximum loan period is 7 days
        $daysDifference = Carbon::parse($data['tgl_pinjam'])->diffInDays(Carbon::parse($data['tgl_kembali']));
        if ($daysDifference > 7) {
            return redirect()->back()->withInput()->withErrors(['tgl_kembali' => 'Maksimal peminjaman adalah 7 hari. Jika ingin lebih lama, silakan gunakan fitur perpanjangan setelah peminjaman disetujui.']);
        }

        // Validate stock availability
        $buku = Buku::find($data['id_buku']);
        if (!$buku || $buku->stok < $data['jumlah']) {
            return redirect()->back()->withInput()->withErrors(['jumlah' => 'Stok buku tidak mencukupi.']);
        }

        // create peminjaman
        $peminjaman = new Peminjaman();
        $peminjaman->nama_peminjam = $data['peminjam'];
        $peminjaman->id_buku = $data['id_buku'];
        $peminjaman->tgl_pinjam = $data['tgl_pinjam'];
        $peminjaman->tgl_kembali = $data['tgl_kembali'];
        $peminjaman->jumlah = $data['jumlah'];
        $peminjaman->status = 'pending';
        $peminjaman->approved = false;
        $peminjaman->id_user = Auth::id();
        $peminjaman->save();

        // Do not reduce stock until approved
        // Stock will be reduced when perpustakawan approves the peminjaman

        return redirect()->route(Auth::user()->role . '.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function kembali($id)
    {
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan mengembalikan buku.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        // Only allow return if approved
        if (!$peminjaman->approved) {
            return redirect()->back()->with('error', 'Peminjaman belum disetujui oleh perpustakawan.');
        }

        $peminjaman->update(['status' => 'dikembalikan']);

        // Restore stock
        $buku = Buku::find($peminjaman->id_buku);
        if ($buku) {
            $buku->stok += $peminjaman->jumlah;
            $buku->save();
        }

        return redirect()->route(Auth::user()->role . '.peminjaman.dikembalikan')->with('success', 'Buku berhasil dikembalikan.');
    }

    public function dikembalikan()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->where('id_user', Auth::id())
            ->latest()
            ->get();

        return view('peminjaman.dikembalikan', compact('peminjaman'));
    }

    public function approve($id)
    {
        if (Auth::user()->role !== 'perpustakawan') {
            return redirect()->back()->with('error', 'Hanya perpustakawan yang dapat menyetujui peminjaman.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->approved) {
            return redirect()->back()->with('error', 'Peminjaman sudah disetujui.');
        }

        // Check stock availability
        $buku = Buku::find($peminjaman->id_buku);
        if (!$buku || $buku->stok < $peminjaman->jumlah) {
            return redirect()->back()->with('error', 'Stok buku tidak mencukupi.');
        }

        // Approve and reduce stock
        $peminjaman->update(['approved' => true, 'status' => 'dipinjam']);
        $buku->stok -= $peminjaman->jumlah;
        $buku->save();

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject($id)
    {
        if (Auth::user()->role !== 'perpustakawan') {
            return redirect()->back()->with('error', 'Hanya perpustakawan yang dapat menolak peminjaman.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->approved) {
            return redirect()->back()->with('error', 'Peminjaman sudah disetujui, tidak dapat ditolak.');
        }

        $peminjaman->update(['status' => 'ditolak']);

        return redirect()->back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function perpanjang($id)
    {
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan memperpanjang peminjaman.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        // Only allow extension if approved and not returned
        if (!$peminjaman->approved || $peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Peminjaman belum disetujui atau sudah dikembalikan.');
        }

        // Check if already extended (you might want to add a field for this)
        // For now, allow only one extension

        return view('peminjaman.perpanjang', compact('peminjaman'));
    }

    public function perpanjangStore(Request $request, $id)
    {
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan memperpanjang peminjaman.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        // Only allow extension if approved and not returned
        if (!$peminjaman->approved || $peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Peminjaman belum disetujui atau sudah dikembalikan.');
        }

        $validator = Validator::make($request->all(), [
            'tgl_kembali_baru' => 'required|date|after:' . $peminjaman->tgl_kembali,
        ], [
            'tgl_kembali_baru.after' => 'Tanggal kembali baru harus setelah tanggal kembali saat ini.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        // Validate maximum extension period (e.g., additional 7 days)
        $currentReturnDate = Carbon::parse($peminjaman->tgl_kembali);
        $newReturnDate = Carbon::parse($request->tgl_kembali_baru);
        $extensionDays = $currentReturnDate->diffInDays($newReturnDate);

        if ($extensionDays > 7) {
            return redirect()->back()->withErrors(['tgl_kembali_baru' => 'Maksimal perpanjangan adalah 7 hari.']);
        }

        $peminjaman->update(['tgl_kembali' => $request->tgl_kembali_baru]);

        return redirect()->route(Auth::user()->role . '.peminjaman.index')->with('success', 'Peminjaman berhasil diperpanjang.');
    }
}
