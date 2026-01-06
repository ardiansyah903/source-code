<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function create(Request $request)
    {
        $kategori = Kategori::create([
            'nama' => $request->nama
        ]);

        return response()->json($kategori);
    }

    public function read()
    {
        return response()->json(Kategori::all());
    }

    public function update(Request $request)
    {
        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kategori->update([
            'nama' => $request->nama
        ]);

        return response()->json($kategori);
    }

    public function delete(Request $request)
    {
        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kategori->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
