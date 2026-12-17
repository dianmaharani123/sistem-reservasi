<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
protected $fillable = [
    'user_id',
    'nama_pemesan',
    'no_telepon',
    'lapangan_id',
    'tanggal_reservasi',
    'jam_mulai',
    'jam_selesai',
    'status',
    'total_harga',
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}