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
                <th>Approved</th>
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
                        <span class="badge bg-success">Dikembalikan.</span>
                    @elseif($item->status == 'pending')
                        <span class="badge bg-secondary">Pending.</span>
                    @elseif($item->status == 'ditolak')
                        <span class="badge bg-danger">Ditolak!</span>
                    @else
                        <span class="badge bg-warning text-dark">Dipinjam.</span>
                    @endif
                </td>
                <td>
                    @if($item->approved)
                        <span class="badge bg-success">Ya</span>
                    @else
                        <span class="badge bg-danger">Tidak</span>
                    @endif
                </td>
                <td>
                    @if(Auth::user()->role == 'perpustakawan')
                        @if($item->status == 'pending')
                            <form action="{{ route('perpustakawan.peminjaman.approve', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui peminjaman ini?')">Setujui</button>
                            </form>
                            <form action="{{ route('perpustakawan.peminjaman.reject', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                            </form>
                        @endif
                    @else
                        @if($item->status == 'dipinjam' && $item->approved)
                            <a href="{{ route(auth()->user()->role . '.peminjaman.perpanjang', $item->id) }}" class="btn btn-sm btn-warning">Perpanjang</a>
                            <form action="{{ route(auth()->user()->role . '.peminjaman.kembali', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin mengembalikan buku ini?')">Kembali</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
