<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = User::whereIn('role', ['siswa', 'guru'])->get();
        return view('perpustakawan.siswa.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $siswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $siswa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $siswa)
    {
        try {
            // Force delete to remove from database permanently
            $siswa->forceDelete();
            return redirect()->route('perpustakawan.siswa.index')->with('success', 'Member berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('perpustakawan.siswa.index')->with('error', 'Gagal menghapus member.');
        }
    }
}
