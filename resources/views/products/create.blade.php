@extends('layouts.app')
@section('content')
<div class="card shadow-sm">
    <div class="card-header">Tambah Foto</div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama Foto</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label>Upload Foto</label>
                <input type="file" name="foto" class="form-control" required>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="/products" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection