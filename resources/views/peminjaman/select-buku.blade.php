@extends('components.layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Pilih Buku untuk Dipinjam</h1>
            <a href="{{ route(auth()->user()->role . '.peminjaman.create') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Form Peminjaman
            </a>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            @forelse($buku as $item)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="position-relative">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top"
                                    alt="{{ $item->judul }}" style="height: 250px; object-fit: cover;">
                            @else
                                <img src="{{ asset('assets/img/no-image.png') }}" class="card-img-top" alt="No Image"
                                    style="height: 250px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="card-title text-truncate mb-2" title="{{ $item->judul }}">
                                <strong>{{ $item->judul }}</strong>
                            </h6>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted small">Jenis:</span>
                                    <span class="badge bg-info">{{ $item->jenis->nama ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted small">Kondisi:</span>
                                    <span class="badge bg-{{ $item->kondisi == 'baik' ? 'success' : 'warning' }}">
                                        {{ $item->kondisi }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Stok:</span>
                                    <span
                                        class="badge bg-{{ $item->stok > 5 ? 'success' : ($item->stok > 0 ? 'warning' : 'danger') }}">
                                        <i class="fas fa-box me-1"></i>{{ $item->stok }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-auto">
                                <div class="mt-2">
                                    <a href="{{ route(auth()->user()->role . '.peminjaman.create', ['buku_id' => $item->id]) }}" class="btn btn-outline-primary btn-sm">Pilih Buku</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning">
                        <h4><i class="icon fas fa-exclamation-triangle"></i> Tidak ada buku tersedia!</h4>
                        Tidak ada buku dengan stok lebih dari 0 saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
