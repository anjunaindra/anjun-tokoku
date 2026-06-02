<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ItemPesanan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        return response()->json(Pesanan::with('items.barang')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah'    => 'required|integer|min:1',
            'catatan'           => 'nullable|string',
        ]);

        $kode = 'ORD-' . strtoupper(uniqid());
        $totalBayar = 0;

        $pesanan = Pesanan::create([
            'user_id'      => $request->user()->id,
            'kode_pesanan' => $kode,
            'status'       => 'pending',
            'total_bayar'  => 0,
            'catatan'      => $request->catatan,
        ]);

        foreach ($request->items as $item) {
            $barang   = Barang::findOrFail($item['barang_id']);
            $subtotal = $barang->harga * $item['jumlah'];
            $totalBayar += $subtotal;

            ItemPesanan::create([
                'pesanan_id'   => $pesanan->id,
                'barang_id'    => $barang->id,
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $barang->harga,
                'subtotal'     => $subtotal,
            ]);
        }

        $pesanan->update(['total_bayar' => $totalBayar]);

        return response()->json([
            'pesan'   => 'Pesanan berhasil dibuat',
            'pesanan' => $pesanan->load('items.barang'),
        ], 201);
    }

    public function show(Pesanan $pesanan)
    {
        return response()->json($pesanan->load('items.barang'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $pesanan->update($request->only('status', 'catatan'));
        return response()->json([
            'pesan' => 'Pesanan diperbarui',
            'data'  => $pesanan,
        ]);
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return response()->json(['pesan' => 'Pesanan berhasil dihapus']);
    }
}