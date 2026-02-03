<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::paginate(5);
        return view('produk.index', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga'      => 'required|numeric',
            'Stok'       => 'required|integer',
        ]);

        Produk::create([
            'NamaProduk' => $request->NamaProduk,
            'Harga'      => $request->Harga,
            'Stok'       => $request->Stok,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produks = Produk::paginate(5);
        $editProduk = Produk::where('ProdukId', $id)->firstOrFail();

        return view('produk.index', compact('produks', 'editProduk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga'      => 'required|numeric',
            'Stok'       => 'required|integer',
        ]);

        Produk::where('ProdukId', $id)->update([
            'NamaProduk' => $request->NamaProduk,
            'Harga'      => $request->Harga,
            'Stok'       => $request->Stok,
        ]);

        return back()->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        Produk::where('ProdukId', $id)->delete();
        return back()->with('success', 'Produk berhasil dihapus');
    }
}
