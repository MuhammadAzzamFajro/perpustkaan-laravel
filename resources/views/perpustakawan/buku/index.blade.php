@extends('components.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Daftar Buku</h1>
    <a href="{{ route('perpustakawan.buku.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>
    <div class="row">
        @foreach ($buku as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
                @else
                <img src="{{ asset('assets/img/no-image.png') }}" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->judul }}</h5>
                    <p class="card-text"><strong>Jenis:</strong> {{ $item->jenis->nama ?? '-' }}</p>
                    <p class="card-text"><strong>Kondisi:</strong> {{ $item->kondisi }}</p>
                    <p class="card-text"><strong>Stok:</strong> {{ $item->stok }}</p>

                    <!-- Action Buttons -->
                    <div class="mt-auto">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('perpustakawan.buku.edit', $item->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('perpustakawan.buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-group .btn {
        flex: 1;
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush
