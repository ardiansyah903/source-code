<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|integer'
        ]);

        $produk = Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk
        ]);
    }

    public function read()
    {
        return response()->json(Produk::all());
    }

    public function update(Request $request)
    {
        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $produk->update($request->only('nama', 'harga'));

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data' => $produk
        ]);
    }

    public function delete(Request $request)
    {
        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $produk->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
