@extends('components.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Edit Buku</h1>
    <form action="{{ route('perpustakawan.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" class="form-control" id="judul" name="judul" value="{{ $buku->judul }}" required>
        </div>
        <div class="form-group">
            <label for="jenis_id">Jenis</label>
            <select class="form-control" id="jenis_id" name="jenis_id" required>
                <option value="">Pilih Jenis</option>
                @foreach($jenis as $j)
                    <option value="{{ $j->id }}" {{ $buku->jenis_id == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <input type="text" class="form-control" id="kondisi" name="kondisi" value="{{ $buku->kondisi }}" required>
        </div>
        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="{{ $buku->stok }}" required>
        </div>
        <div class="form-group">
            <label for="gambar">Gambar</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            @if ($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->judul }}" width="100" class="mt-2">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('perpustakawan.buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
