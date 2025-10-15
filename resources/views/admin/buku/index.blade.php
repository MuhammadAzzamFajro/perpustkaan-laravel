@extends('components.layouts.app')

@section('title', 'Kelola Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Buku</h2>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($books as $buku)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->jenis->nama ?? '-' }}</td>
            <td>{{ $buku->stok }}</td>
            <td>
                @if($buku->gambar)
                    <img src="{{ asset('storage/' . $buku->gambar) }}" width="60" class="rounded">
                @else
                    <span class="text-muted">Tidak ada</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.books.edit', $buku->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.books.destroy', $buku->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada buku</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
