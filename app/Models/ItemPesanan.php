<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPesanan extends Model
{
    protected $fillable = [
        'pesanan_id', 'barang_id', 'jumlah', 'harga_satuan', 'subtotal'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}