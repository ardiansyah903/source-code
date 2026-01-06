<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        $pelanggan = Pelanggan::create([
            'nama' => $request->nama,
            'email' => $request->email
        ]);

        return response()->json($pelanggan);
    }

    public function read()
    {
        return response()->json(Pelanggan::all());
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pelanggan->update([
            'nama' => $request->nama,
            'email' => $request->email
        ]);

        return response()->json($pelanggan);
    }

    public function delete(Request $request)
    {
        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pelanggan->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
