<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Jenis;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerpustakawanController extends Controller
{
    public function index()
    {
        $hitungBuku = Buku::count();
        $hitungJenis = Jenis::count();
        $hitungSiswa = User::where('role', 'siswa')->count();

        $logPeminjaman  = Peminjaman::with(['user', 'buku'])->latest()->limit(10)->get();

        return view('', [
            'hitungBuku' => $hitungBuku,
            'hitungJenis' => $hitungJenis,
            'hitungSiswa' => $hitungSiswa,
            'logPeminjaman' => $logPeminjaman,
        ]);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('', ['user' => $user]);
    }

    public function profileEdit()
    {
        $user = Auth::user();
        return view('', ['user' => $user]);
    }

    public function profileUpdate(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|max:255',
            'phone' => 'numeric',
            'address' => 'string|nullable',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'address'));

        return redirect()->route('')->with('status', 'Profil berhasil diperbarui.');
    }

    public function showSiswa()
    {
        $siswa = User::where('role', 'siswa')->get();

        return view('', ['siswa' => $siswa]);
    }

    public function detail($slug)
    {
        $siswa = User::where('slug', $slug)->firstOrFail();
        $logPeminjaman = Peminjaman::with(['user', 'buku'])->where('user_id', $siswa->id)->latest()->get();
        return view('', ['siswa' => $siswa, 'logPeminjaman' => $logPeminjaman]);
    }

    public function edit($slug)
    {
        $siswa = User::where('slug', $slug)->firstOrFail();
        return view('', ['siswa' => $siswa]);
    }

    public function update(Request $request, $slug) {
        $siswa = User::where('slug', $slug)->firstOrFail();

        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|max:255',
            'phone' => 'numeric',
            'address' => 'string|nullable',
            'role' => 'in:siswa,guru,perpustakawan',
        ]);

        $siswa->update($request->only('name', 'phone', 'address', 'role'));

        return redirect()->route('')->with('status', 'Siswa berhasil diperbarui.');
    }

    public function ban($slug)
    {
        $siswa = User::where('slug', $slug)->firstOrFail();
        return view('', ['siswa' => $siswa]);
    }

    public function destroy($slug)
    {
        $siswa = User::where('slug', $slug)->firstOrFail();
        $siswa->delete();
        return redirect()->route('')->with('status', 'Siswa berhasil di-ban.');
    }

    public function banned()
    {
        $bannedSiswa = User::onlyTrashed()->where('role', 'siswa')->get();
        return view('', ['bannedSiswa' => $bannedSiswa]);
    }

    public function restore($slug)
    {
        $siswa = User::withTrashed()->where('slug', $slug)->firstOrFail();
        $siswa->restore();
        return redirect()->route('')->with('status', 'Siswa berhasil dipulihkan.');
    }

}
