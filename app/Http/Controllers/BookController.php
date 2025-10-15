<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // ✅ Tampilkan semua buku
    public function index()
    {
        $buku = Buku::with('jenis')->latest()->get();
        return view('buku.index', compact('buku'));
    }

    // ✅ Form Tambah Buku
    public function create()
    {
        $jenis = Jenis::all();
        return view('buku.create', compact('jenis'));
    }

    // ✅ Simpan Buku
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kondisi' => 'nullable|string',
            'jenis_id' => 'required|exists:jenis,id',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fileName = null;
        if ($request->hasFile('gambar')) {
            $fileName = $request->file('gambar')->store('buku', 'public');
        }

        Buku::create([
            'judul' => $request->judul,
            'kondisi' => $request->kondisi,
            'jenis_id' => $request->jenis_id,
            'stok' => $request->stok,
            'gambar' => $fileName,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // ✅ Form Edit Buku
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $jenis = Jenis::all();
        return view('buku.edit', compact('buku', 'jenis'));
    }

    // ✅ Update Buku
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'kondisi' => 'nullable|string',
            'jenis_id' => 'required|exists:jenis,id',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $buku = Buku::findOrFail($id);

        // Hapus gambar lama jika ada upload gambar baru
        if ($request->hasFile('gambar')) {
            if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $fileName = $request->file('gambar')->store('buku', 'public');
        } else {
            $fileName = $buku->gambar;
        }

        $buku->update([
            'judul' => $request->judul,
            'kondisi' => $request->kondisi,
            'jenis_id' => $request->jenis_id,
            'stok' => $request->stok,
            'gambar' => $fileName,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    // ✅ Hapus Buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus gambar dari storage
        if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
            Storage::disk('public')->delete($buku->gambar);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
