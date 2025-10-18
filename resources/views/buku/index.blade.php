@extends('components.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Daftar Buku</h1>
    <div class="row">
        @foreach ($buku as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top mx-auto d-block" alt="{{ $item->judul }}" style="height: 300px; width: auto; max-width: 100%; object-fit: contain;">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->judul }}</h5>
                    <p class="card-text"><strong>Kondisi:</strong> {{ $item->kondisi }}</p>
                    <p class="card-text"><strong>Stok:</strong> {{ $item->stok }}</p>
                    <div class="mt-auto">
                        @if(Auth::user()->role == 'siswa' || Auth::user()->role == 'guru')
                        <a href="{{ route(Auth::user()->role . '.buku.select') }}" class="btn btn-info btn-block">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                        @else
                        <span class="text-muted">Tidak dapat meminjam</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
