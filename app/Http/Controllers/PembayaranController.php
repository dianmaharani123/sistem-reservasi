<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Tampilkan form pilih metode pembayaran
    public function create(Reservasi $reservasi)
    {
        // Cegah akses kalau reservasi belum dikonfirmasi admin
        if ($reservasi->status !== 'confirmed') {
            return redirect()->route('reservasi.index')->with('error', 'Reservasi ini belum dikonfirmasi admin.');
        }

        // Cegah bayar dobel kalau sudah pernah bayar
        if ($reservasi->pembayaran) {
            return redirect()->route('invoice.show', $reservasi)->with('error', 'Reservasi ini sudah dibayar.');
        }

        return view('pembayaran.create', compact('reservasi'));
    }

    // Simpan pilihan metode pembayaran
    public function store(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'metode' => 'required|in:tunai,qris',
        ]);

        Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'metode' => $validated['metode'],
            'status_pembayaran' => 'lunas', // langsung dianggap lunas, tanpa verifikasi
            'jumlah' => $reservasi->total_harga,
            'tanggal_bayar' => now(),
        ]);

        return redirect()->route('invoice.show', $reservasi)->with('success', 'Pembayaran berhasil dicatat!');
    }
}