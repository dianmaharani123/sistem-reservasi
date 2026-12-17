<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\InvoiceController;
use App\Models\Lapangan;
use App\Models\Reservasi;
use App\Models\Pembayaran;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        $stats = [
            'total_lapangan' => Lapangan::count(),
            'pending' => Reservasi::where('status', 'pending')->count(),
            'confirmed' => Reservasi::where('status', 'confirmed')->count(),
            'pendapatan' => Pembayaran::where('status_pembayaran', 'lunas')->sum('jumlah'),
        ];
        $recent = Reservasi::with(['user', 'lapangan'])->latest()->take(5)->get();
    } else {
        $stats = [
            'pending' => Reservasi::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'confirmed' => Reservasi::where('user_id', auth()->id())->where('status', 'confirmed')->count(),
            'total' => Reservasi::where('user_id', auth()->id())->count(),
        ];
        $recent = Reservasi::with('lapangan')->where('user_id', auth()->id())->latest()->take(5)->get();
    }

    return view('dashboard', compact('stats', 'recent'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// ==== LAPANGAN ====
Route::middleware(['auth'])->group(function () {
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/lapangan/create', [LapanganController::class, 'create'])->name('lapangan.create');
    Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
    Route::get('/lapangan/{lapangan}/edit', [LapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{lapangan}', [LapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/lapangan/{lapangan}', [LapanganController::class, 'show'])->name('lapangan.show');
});

// ==== RESERVASI ====
Route::middleware(['auth'])->group(function () {
    Route::get('/lapangan/{lapangan}/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::delete('/reservasi/{reservasi}', [ReservasiController::class, 'destroy'])->name('reservasi.destroy');
    Route::patch('/reservasi/{reservasi}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::patch('/reservasi/{reservasi}/konfirmasi', [ReservasiController::class, 'konfirmasi'])->name('reservasi.konfirmasi');
    Route::patch('/reservasi/{reservasi}/tolak', [ReservasiController::class, 'tolak'])->name('reservasi.tolak');
});

// ==== PEMBAYARAN & INVOICE ====
Route::middleware(['auth'])->group(function () {
    Route::get('/reservasi/{reservasi}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/reservasi/{reservasi}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/reservasi/{reservasi}/invoice', [InvoiceController::class, 'show'])->name('invoice.show');
    Route::get('/reservasi/{reservasi}/invoice/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoice.pdf');
});