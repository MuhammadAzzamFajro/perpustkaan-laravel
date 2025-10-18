@extends('components.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Detail Buku</h1>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{{ $buku->judul }}</h3>
            <p><strong>Jenis:</strong> {{ $buku->jenis->nama ?? '-' }}</p>
            <p><strong>Kondisi:</strong> {{ $buku->kondisi }}</p>
            <p><strong>Stok:</strong> {{ $buku->stok }}</p>
            @if ($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->judul }}" class="img-fluid" style="max-width: 300px;">
            @endif
            <a href="{{ route('perpustakawan.buku.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
