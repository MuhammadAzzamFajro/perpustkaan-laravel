<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'perpustakawan') {
            $peminjaman = Peminjaman::with(['user','buku'])->latest()->get();
        } else {
            $peminjaman = Peminjaman::with(['user','buku'])->where('id_user', Auth::id())->latest()->get();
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

        $request->validate([
            'peminjam' => 'required|string|max:255',
            'id_buku' => 'required',
            'tgl_pinjam' => 'required|date|before_or_equal:today',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'jumlah' => 'required|integer|min:1',
        ], [
            'tgl_pinjam.before_or_equal' => 'Tanggal pinjam tidak boleh di masa depan.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',
        ]);

        // Validate stock availability
        $buku = Buku::find($request->id_buku);
        if (!$buku || $buku->stok < $request->jumlah) {
            return redirect()->back()->withInput()->withErrors(['jumlah' => 'Stok buku tidak mencukupi.']);
        }

        // Since 'peminjam' column does not exist, store peminjam name in 'nama_peminjam' column instead
        $peminjaman = new Peminjaman();
        $peminjaman->nama_peminjam = $request->peminjam;
        $peminjaman->id_buku = $request->id_buku;
        $peminjaman->tgl_pinjam = $request->tgl_pinjam;
        $peminjaman->tgl_kembali = $request->tgl_kembali;
        $peminjaman->jumlah = $request->jumlah;
        $peminjaman->status = 'dipinjam';
        $peminjaman->id_user = Auth::id();
        $peminjaman->save();

        // Reduce stock of the borrowed book by the borrowed quantity
        $buku = Buku::find($request->id_buku);
        if ($buku && $buku->stok >= $request->jumlah) {
            $buku->stok -= $request->jumlah;
            $buku->save();
        } else {
            return redirect()->back()->withInput()->withErrors(['jumlah' => 'Stok buku tidak mencukupi.']);
        }

        return redirect()->route(Auth::user()->role . '.peminjaman.index')->with('success','Peminjaman berhasil ditambahkan');
    }

    public function kembali($id)
    {
        if (Auth::user()->role === 'perpustakawan') {
            return redirect()->route('perpustakawan.buku.index')->with('error', 'Perpustakawan tidak diperbolehkan mengembalikan buku.');
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'dikembalikan']);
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
}
