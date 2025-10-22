@extends('components.layouts.app')

@section('content')
    <div class="container">
        @if (Auth::user()->role == 'perpustakawan')
            <div class="alert alert-danger">Perpustakawan tidak diperbolehkan melakukan peminjaman buku.</div>
            <a href="{{ route('perpustakawan.buku.index') }}" class="btn btn-secondary">Kembali ke Daftar Buku</a>
        @else
            <h2 class="mb-3"> Tambah Peminjaman Buku</h2>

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
                    <form action="{{ route(auth()->user()->role . '.peminjaman.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="peminjam" class="form-label">Peminjam</label>
                                <input type="text" name="peminjam" id="peminjam" class="form-control"
                                    placeholder="Masukkan nama peminjam" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Buku</label>
                                <input type="text" class="form-control" id="selected_buku_title" readonly
                                    value="{{ $selectedBuku->judul ?? '-- Belum ada buku dipilih --' }}">
                                <!-- hidden input wajib dikirim ke backend -->
                                <input type="hidden" name="id_buku" id="id_buku"
                                    value="{{ $selectedBukuId ?? old('id_buku') }}">
                                <div class="mt-2">
                                    <a href="{{ route(auth()->user()->role . '.peminjaman.selectBuku') }}"
                                        class="btn btn-outline-primary btn-sm">Pilih Buku</a>
                                </div>

                                @if ($selectedBuku ?? null)
                                    <div class="mt-2">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="position-relative me-3">
                                                        @if ($selectedBuku->gambar)
                                                            <img src="{{ asset('storage/' . $selectedBuku->gambar) }}"
                                                                alt="{{ $selectedBuku->judul }}"
                                                                style="height: 80px; width: 60px; object-fit: cover; border-radius: 4px;">
                                                        @else
                                                            <img src="{{ asset('assets/img/no-image.png') }}" alt="No Image"
                                                                style="height: 80px; width: 60px; object-fit: cover; border-radius: 4px;">
                                                        @endif
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="card-title mb-2">
                                                            <strong>{{ $selectedBuku->judul }}</strong></h6>
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="text-muted small">Jenis:</span>
                                                            <span
                                                                class="badge bg-info">{{ $selectedBuku->jenis->nama ?? '-' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="text-muted small">Kondisi:</span>
                                                            <span
                                                                class="badge bg-{{ $selectedBuku->kondisi == 'baik' ? 'success' : 'warning' }}">
                                                                {{ $selectedBuku->kondisi }}
                                                            </span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-muted small">Stok:</span>
                                                            <span
                                                                class="badge bg-{{ $selectedBuku->stok > 5 ? 'success' : ($selectedBuku->stok > 0 ? 'warning' : 'danger') }}">
                                                                <i class="fas fa-box me-1"></i>{{ $selectedBuku->stok }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tgl_pinjam" class="form-label">Tanggal Pinjam</label>
                                <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control" min="1"
                                    value="1" required>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route(auth()->user()->role . '.peminjaman.index') }}"
                                class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

   <script>
-        $(document).ready(function() {
-            $('#id_user').select2({
-                placeholder: "Pilih Peminjam",
-                allowClear: true
-            });
-
-            // Set selected book if available
-            @if ($selectedBuku ?? null)
-                $('#selected-book').val('{{ $selectedBuku->judul }}');
-                $('#id_buku').val('{{ $selectedBukuId }}');
-            @endif
-        });
-    </script>
+...
+    <script>
+        $(document).ready(function() {
+            // jika ada buku terpilih dari query string, set ke field yang ada
+            @if(!empty($selectedBuku))
+                var title = {!! json_encode($selectedBuku->judul) !!};
+                var id = {!! json_encode($selectedBukuId) !!};
+                $('#selected_buku_title').val(title);
+                $('#id_buku').val(id);
+            @endif
+        });
+    </script>
@endsection
