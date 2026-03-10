@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h2 class="d-inline">Data Foto</h2>
    @if(Auth::user()->role == 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm float-end mt-1">Tambah Foto</a>
    @endif
</div>
<hr>

<div class="row">
    @foreach($products as $p)
    <div class="col-md-3 mb-4">
        <div class="card">
            {{-- Gambar disesuaikan ukurannya agar sedikit lebih mungil --}}
            <img src="{{ asset('images/' . $p->foto) }}" class="card-img-top" alt="{{ $p->nama_produk }}" style="height:200px; object-fit:cover;">

            <div class="card-body text-center">
                <h6 class="card-title">{{ $p->nama_produk }}</h6>

                {{-- Tombol dibuat sejajar dan seukuran kontennya saja --}}
                <div class="mt-3">
                    <a href="{{ route('products.show', $p->id) }}" class="btn btn-info btn-sm text-white">Detail</a>

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>

@if($products->isEmpty())
    <div class="alert alert-secondary text-center mt-3">
        Belum ada foto yang ditambahkan.
    </div>
@endif

@endsection