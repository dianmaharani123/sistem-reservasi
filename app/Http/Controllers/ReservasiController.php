<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    // Riwayat reservasi
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $reservasis = Reservasi::with(['user', 'lapangan'])->latest()->get();
        } else {
            $reservasis = Reservasi::with('lapangan')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('reservasi.index', compact('reservasis'));
    }

    // Form buat reservasi baru untuk 1 lapangan tertentu
    public function create(Lapangan $lapangan)
    {
        return view('reservasi.create', compact('lapangan'));
    }

    // Simpan reservasi baru
public function store(Request $request)
{
    $validated = $request->validate([
        'lapangan_id' => 'required|exists:lapangans,id',
        'nama_pemesan' => 'required|string|max:255',
        'no_telepon' => 'required|string|max:20',
        'tanggal_reservasi' => 'required|date|after_or_equal:today',
        'jam_mulai' => 'required',
        'jam_selesai' => 'required|after:jam_mulai',
    ]);

    $lapangan = Lapangan::findOrFail($validated['lapangan_id']);

    $mulai = strtotime($validated['jam_mulai']);
    $selesai = strtotime($validated['jam_selesai']);
    $totalJam = ($selesai - $mulai) / 3600;
    $totalHarga = $totalJam * $lapangan->harga_per_jam;

    Reservasi::create([
        'user_id' => auth()->id(),
        'nama_pemesan' => $validated['nama_pemesan'],
        'no_telepon' => $validated['no_telepon'],
        'lapangan_id' => $validated['lapangan_id'],
        'tanggal_reservasi' => $validated['tanggal_reservasi'],
        'jam_mulai' => $validated['jam_mulai'],
        'jam_selesai' => $validated['jam_selesai'],
        'status' => 'pending',
        'total_harga' => $totalHarga,
    ]);

    return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibuat! Menunggu konfirmasi admin.');
}
    // Detail 1 reservasi
    public function show(Reservasi $reservasi)
    {
        return view('reservasi.show', compact('reservasi'));
    }

    // Admin: konfirmasi reservasi
    public function konfirmasi(Reservasi $reservasi)
    {
        $reservasi->update(['status' => 'confirmed']);
        return redirect()->back()->with('success', 'Reservasi berhasil dikonfirmasi.');
    }

    // Admin: tolak reservasi
    public function tolak(Reservasi $reservasi)
    {
        $reservasi->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Reservasi ditolak.');
    }

    // Pelanggan: batalkan reservasi (hanya jika masih pending)
    public function destroy(Reservasi $reservasi)
    {
        if ($reservasi->status !== 'pending') {
            return redirect()->back()->with('error', 'Reservasi yang sudah dikonfirmasi tidak bisa dibatalkan.');
        }

        $reservasi->delete();
        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }
}