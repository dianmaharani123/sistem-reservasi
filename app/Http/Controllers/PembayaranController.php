<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // Tampilkan form pilih metode pembayaran
    public function create(Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        return $this->cegahPembayaran($reservasi)
            ?? view('pembayaran.create', compact('reservasi'));
    }

    // Simpan pilihan metode, menunggu verifikasi admin
    public function store(Request $request, Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        $data = $request->validate([
            'metode' => 'required|in:tunai,qris',
        ]);

        return DB::transaction(function () use ($reservasi, $data) {
            // Kunci reservasi agar klik ganda tidak membuat dua pembayaran
            $terkunci = Reservasi::lockForUpdate()->findOrFail($reservasi->id);

            if ($tolak = $this->cegahPembayaran($terkunci)) {
                return $tolak;
            }

            Pembayaran::create([
                'reservasi_id'      => $terkunci->id,
                'metode'            => $data['metode'],
                'status_pembayaran' => 'menunggu',
                'jumlah'            => $terkunci->total_harga,
            ]);

            return redirect()->route('reservasi.index')
                ->with('success', 'Metode pembayaran disimpan. Menunggu verifikasi admin.');
        });
    }

    // Admin: tandai lunas setelah uang benar-benar diterima
    public function verifikasi(Reservasi $reservasi)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $pembayaran = $reservasi->pembayaran;

        if (! $pembayaran || $pembayaran->status_pembayaran !== 'menunggu') {
            return back()->with('error', 'Tidak ada pembayaran yang perlu diverifikasi.');
        }

        $pembayaran->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar'     => now(),
        ]);

        return back()->with('success', 'Pembayaran sudah diverifikasi.');
    }

    // Mengembalikan redirect jika reservasi tidak boleh dibayar
    private function cegahPembayaran(Reservasi $reservasi)
    {
        if ($reservasi->status !== 'confirmed') {
            return redirect()->route('reservasi.index')->with('error', 'Reservasi ini belum dikonfirmasi admin.');
        }

        if ($reservasi->pembayaran) {
            return redirect()->route('reservasi.index')->with('error', 'Pembayaran untuk reservasi ini sudah tercatat.');
        }

        return null;
    }

    private function pastikanBerhakAkses(Reservasi $reservasi): void
    {
        $user = auth()->user();

        abort_unless($user->role === 'admin' || (int) $reservasi->user_id === (int) $user->id, 403);
    }
}