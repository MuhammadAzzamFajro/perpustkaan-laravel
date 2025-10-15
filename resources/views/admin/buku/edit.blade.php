@extends('components.layouts.app')

@section('title', 'Edit Buku')

@section('content')
<h2>Edit Buku</h2>

<form action="{{ route('admin.books.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ $buku->judul }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="jenis_id" class="form-control" required>
            @foreach($jenis as $j)
                <option value="{{ $j->id }}" {{ $buku->jenis_id == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Stok Buku</label>
        <input type="number" name="stok" value="{{ $buku->stok }}" class="form-control" min="1" required>
    </div>

    <div class="form-group">
        <label>Upload Gambar Baru</label>
        @if($buku->gambar)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $buku->gambar) }}" width="80">
            </div>
        @endif
        <input type="file" name="gambar" class="form-control">
    </div>

    <button class="btn btn-primary mt-3" type="submit">Update</button>
    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary mt-3">Batal</a>
</form>
@endsection
