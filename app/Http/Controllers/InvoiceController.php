<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function show(Reservasi $reservasi)
    {
        return view('invoice.show', compact('reservasi'));
    }

    public function downloadPdf(Reservasi $reservasi)
    {
        $pdf = Pdf::loadView('invoice.pdf', compact('reservasi'));

        return $pdf->download('invoice-'.str_pad($reservasi->id, 5, '0', STR_PAD_LEFT).'.pdf');
    }
}