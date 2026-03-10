@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        {{-- Menggunakan path langsung ke folder public/images/ --}}
        <img src="{{ asset('images/' . $product->foto) }}" class="img-fluid rounded shadow-sm w-100" alt="{{ $product->nama_produk }}">

        <h3 class="mt-3 fw-bold">{{ $product->nama_produk }}</h3>
        <p class="text-muted">{{ $product->deskripsi }}</p>
        <a href="/products" class="btn btn-secondary btn-sm">&laquo; Kembali ke Galeri</a>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Kolom Komentar</div>

            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @forelse($product->comments as $c)
                    <div class="mb-3 p-3 bg-light rounded border-start border-4 border-primary">
                        {{--
                            PENGAMAN DITAMBAHKAN DI SINI
                            Menggunakan ?-> (Null Safe) dan ?? (Default Value)
                        --}}
                        <strong>{{ $c->user?->name ?? 'Pengguna Dihapus' }} </strong>
                        <span class="badge bg-secondary ms-1">{{ $c->user?->role ?? 'User' }}</span>

                        <p class="mb-1 mt-2">{{ $c->komentar }}</p>
                        <small class="text-muted" style="font-size: 0.8rem;">
                            {{ $c->created_at->diffForHumans() }}
                        </small>
                    </div>
                @empty
                    <div class="text-center text-muted my-4">
                        <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    </div>
                @endforelse
            </div>

            <div class="card-footer bg-white">
                <form action="{{ route('comments.store', $product->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="komentar" class="form-control" placeholder="Tulis komentar Anda di sini..." required>
                        <button class="btn btn-primary" type="submit">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection