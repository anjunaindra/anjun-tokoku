<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        return response()->json(Barang::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required|string',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'kategori'    => 'in:elektronik,pakaian,makanan,lainnya',
        ]);

        return response()->json(Barang::create($data), 201);
    }

    public function show(Barang $barang)
    {
        return response()->json($barang);
    }

    public function update(Request $request, Barang $barang)
    {
        $barang->update($request->all());
        return response()->json([
            'pesan' => 'Barang diperbarui',
            'data'  => $barang,
        ]);
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return response()->json(['pesan' => 'Barang berhasil dihapus']);
    }
}