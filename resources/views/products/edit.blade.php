@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit Foto: {{ $product->nama_produk }}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label text-muted">Nama Foto</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label text-muted">Deskripsi Foto</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Foto Saat Ini</label>
                        <div class="mb-2">
                            {{-- Menggunakan asset path ke public/images/ --}}
                            <img src="{{ asset('images/' . $product->foto) }}" alt="Foto Lama" class="img-thumbnail" style="max-height: 200px;">
                        </div>

                        <label for="foto" class="form-label text-muted">Ganti Foto (Biarkan kosong jika tidak ingin mengubah foto)</label>
                        <input type="file" id="foto" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Format yang didukung: JPG, JPEG, PNG.</small>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary text-white">
                            &laquo; Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            Update Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection