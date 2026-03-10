<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; // Tambahkan ini untuk fungsi hapus file

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create() {
        if(Auth::user()->role != 'admin') return abort(403);
        return view('products.create');
    }

    public function store(Request $request) {
        if(Auth::user()->role != 'admin') return abort(403);

        $request->validate([
            'nama_produk' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Buat nama file unik dan simpan langsung ke folder public/images
        $fotoName = time() . '.' . $request->foto->extension();
        $request->foto->move(public_path('images'), $fotoName);

        Product::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName // Simpan nama filenya saja
        ]);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product) {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product) {
        if(Auth::user()->role != 'admin') return abort(403);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product) {
        if(Auth::user()->role != 'admin') return abort(403);

        $request->validate([
            'nama_produk' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['nama_produk', 'deskripsi']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if(File::exists(public_path('images/'.$product->foto))){
                File::delete(public_path('images/'.$product->foto));
            }

            // Simpan foto baru
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images'), $fotoName);
            $data['foto'] = $fotoName;
        }

        $product->update($data);
        return redirect('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product) {
        if(Auth::user()->role != 'admin') return abort(403);

        // Hapus file fisik dari folder public/images
        if(File::exists(public_path('images/'.$product->foto))){
            File::delete(public_path('images/'.$product->foto));
        }

        $product->delete();
        return redirect('/products')->with('success', 'Produk berhasil dihapus.');
    }
}