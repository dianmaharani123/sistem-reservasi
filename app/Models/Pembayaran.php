<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'reservasi_id',
        'metode',
        'bukti_transfer',
        'status_pembayaran',
        'jumlah',
        'tanggal_bayar',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}