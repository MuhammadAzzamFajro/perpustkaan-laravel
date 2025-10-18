@extends('components.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">📚 Daftar Buku Dikembalikan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                    <span class="badge bg-success">Dikembalikan</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada buku yang dikembalikan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
