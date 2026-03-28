<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('products.produk', compact('produk'));
    }

    public function kasir()
    {
        $produk = Produk::all();
        return view('products.kasir', compact('produk'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'brand' => 'required',
            'deskripsi' => 'nullable'
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'brand' => $request->brand,
            'deskripsi' => $request->deskripsi ?? null
        ]);

        return redirect()->route('products.produk')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit($id)
{
    $produk = Produk::findOrFail($id);
    return view('products.edit', compact('produk'));
}

    public function update(Request $request, $id)
    {

        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'brand' => 'required',
            'deskripsi' => 'nullable'
        ]);

        $produk = Produk::findOrFail($id);

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'brand' => $request->brand,
            'deskripsi' => $request->deskripsi ?? null
        ]);

        return redirect()->route('products.produk')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $product = Produk::findOrFail($id);
        $product->delete();
        return redirect()->route('products.produk')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
