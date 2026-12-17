<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function show(Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        if (! $this->sudahLunas($reservasi)) {
            return $this->belumTersedia();
        }

        return view('invoice.show', compact('reservasi'));
    }

    public function downloadPdf(Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        if (! $this->sudahLunas($reservasi)) {
            return $this->belumTersedia();
        }

        $nomor = str_pad($reservasi->id, 5, '0', STR_PAD_LEFT);

        return Pdf::loadView('invoice.pdf', compact('reservasi'))
            ->download("invoice-{$nomor}.pdf");
    }

    private function sudahLunas(Reservasi $reservasi): bool
    {
        return $reservasi->pembayaran?->status_pembayaran === 'lunas';
    }

    private function belumTersedia()
    {
        return redirect()->route('reservasi.index')
            ->with('error', 'Invoice tersedia setelah pembayaran diverifikasi admin.');
    }

    private function pastikanBerhakAkses(Reservasi $reservasi): void
    {
        $user = auth()->user();

        abort_unless($user->role === 'admin' || (int) $reservasi->user_id === (int) $user->id, 403);
    }
}