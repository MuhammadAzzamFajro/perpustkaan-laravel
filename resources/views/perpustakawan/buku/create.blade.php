@extends('components.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Tambah Buku</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('perpustakawan.buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
        </div>
        <div class="form-group">
            <label for="jenis_id">Jenis</label>
            <select class="form-control" id="jenis_id" name="jenis_id" required>
                <option value="">Pilih Jenis</option>
                @foreach($jenis as $j)
                    <option value="{{ $j->id }}" {{ old('jenis_id') == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <input type="text" class="form-control" id="kondisi" name="kondisi" value="{{ old('kondisi') }}" required>
        </div>
        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok') }}" required>
        </div>
        <div class="form-group">
            <label for="gambar">Gambar</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('perpustakawan.buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
