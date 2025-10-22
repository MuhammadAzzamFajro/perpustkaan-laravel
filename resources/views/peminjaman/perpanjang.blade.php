@extends('components.layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Perpanjang Peminjaman Buku</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Detail Peminjaman</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Buku:</strong></td>
                                <td>{{ $peminjaman->buku->judul }}</td>
                            </tr>
                            <tr>
                                <td><strong>Peminjam:</strong></td>
                                <td>{{ $peminjaman->nama_peminjam }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Pinjam:</strong></td>
                                <td>{{ $peminjaman->tgl_pinjam }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Kembali Saat Ini:</strong></td>
                                <td>{{ $peminjaman->tgl_kembali }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <form action="{{ route(auth()->user()->role . '.peminjaman.perpanjang.store', $peminjaman->id) }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tgl_kembali_baru" class="form-label">Tanggal Kembali Baru</label>
                            <input type="date" name="tgl_kembali_baru" id="tgl_kembali_baru" class="form-control"
                                value="{{ old('tgl_kembali_baru', $peminjaman->tgl_kembali) }}" required>
                            <small class="form-text text-muted">Maksimal perpanjangan 7 hari dari tanggal kembali saat ini.</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perpanjang</button>
                        <a href="{{ route(auth()->user()->role . '.peminjaman.index') }}"
                            class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Set minimum date to current return date + 1 day
            var currentReturnDate = new Date('{{ $peminjaman->tgl_kembali }}');
            currentReturnDate.setDate(currentReturnDate.getDate() + 1);
            var minDate = currentReturnDate.toISOString().split('T')[0];
            $('#tgl_kembali_baru').attr('min', minDate);

            // Set maximum date to current return date + 7 days
            var maxReturnDate = new Date('{{ $peminjaman->tgl_kembali }}');
            maxReturnDate.setDate(maxReturnDate.getDate() + 7);
            var maxDate = maxReturnDate.toISOString().split('T')[0];
            $('#tgl_kembali_baru').attr('max', maxDate);
        });
    </script>
@endsection
