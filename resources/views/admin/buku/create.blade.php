@extends('components.layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<h2>Tambah Buku</h2>

<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="jenis_id" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($jenis as $j)
                <option value="{{ $j->id }}">{{ $j->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Stok Buku</label>
        <input type="number" name="stok" class="form-control" min="1" required>
    </div>

    <div class="form-group">
        <label>Upload Gambar</label>
        <input type="file" name="gambar" class="form-control">
    </div>

    <button class="btn btn-success mt-3" type="submit">Simpan</button>
    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary mt-3">Batal</a>
</form>
@endsection
