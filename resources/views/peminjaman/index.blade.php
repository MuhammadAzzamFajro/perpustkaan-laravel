@extends('components.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">📚 Daftar Pinjam Buku </h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(Auth::user()->role != 'perpustakawan')
        <a href="{{ route(auth()->user()->role . '.peminjaman.create') }}" class="btn btn-primary mb-3">+Tambah Peminjaman</a>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->buku->judul }}</td>
                <td>{{ $item->tgl_pinjam }}</td>
                <td>{{ $item->tgl_kembali }}</td>
                <td>
                    @if($item->status == 'dikembalikan')
                        <span class="badge bg-success">Dikembalikan</span>
                    @else
                        <span class="badge bg-warning text-dark">Dipinjam</span>
                    @endif
                </td>
                <td>
                    @if($item->status != 'dikembalikan' && Auth::user()->role != 'perpustakawan')
                        <form action="{{ route(auth()->user()->role . '.peminjaman.kembali', $item->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin mengembalikan buku ini?')">Kembali</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
