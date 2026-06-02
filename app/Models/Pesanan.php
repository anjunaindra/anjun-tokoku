<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id', 'kode_pesanan', 'status', 'total_bayar', 'catatan'
    ];

    public function items()
    {
        return $this->hasMany(ItemPesanan::class);
    }

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}