<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservasiController extends Controller
{
    private const ZONA_WAKTU = 'Asia/Jakarta';
    private const MAKS_JAM = 4;

    // Riwayat reservasi: admin melihat semua, pelanggan hanya miliknya
    public function index()
    {
        $reservasis = Reservasi::with(['user', 'lapangan', 'pembayaran'])
            ->when(auth()->user()->role !== 'admin', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('reservasi.index', compact('reservasis'));
    }

    // Form reservasi untuk satu lapangan
    public function create(Lapangan $lapangan)
    {
        if ($lapangan->status !== 'aktif') {
            return redirect()->route('lapangan.index')->with('error', 'Lapangan sedang tidak aktif.');
        }

        return view('reservasi.create', compact('lapangan'));
    }

    // Simpan reservasi baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'lapangan_id'       => 'required|exists:lapangans,id',
            'nama_pemesan'      => 'required|string|max:255',
            'no_telepon'        => 'required|string|max:20',
            'tanggal_reservasi' => 'required|date_format:Y-m-d',
            'jam_mulai'         => 'required|date_format:H:i',
            'jam_selesai'       => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $mulai = Carbon::parse("{$data['tanggal_reservasi']} {$data['jam_mulai']}", self::ZONA_WAKTU);
        $selesai = Carbon::parse("{$data['tanggal_reservasi']} {$data['jam_selesai']}", self::ZONA_WAKTU);
        $menit = (int) $mulai->diffInMinutes($selesai);

        if ($mulai->isPast()) {
            $this->tolakInput('jam_mulai', 'Jadwal sudah lewat.');
        }

        if ($menit % 60 !== 0 || $menit > self::MAKS_JAM * 60) {
            $this->tolakInput('jam_selesai', 'Durasi harus 1 sampai ' . self::MAKS_JAM . ' jam, dalam kelipatan 1 jam.');
        }

        DB::transaction(function () use ($data, $menit) {
            // Kunci lapangan agar dua pesanan bersamaan tidak lolos
            $lapangan = Lapangan::lockForUpdate()->findOrFail($data['lapangan_id']);

            if ($lapangan->status !== 'aktif') {
                $this->tolakInput('jam_mulai', 'Lapangan sedang tidak aktif.');
            }

            if ($this->jadwalBentrok($lapangan->id, $data['tanggal_reservasi'], $data['jam_mulai'], $data['jam_selesai'])) {
                $this->tolakInput('jam_mulai', 'Lapangan sudah dibooking pada jam tersebut.');
            }

            Reservasi::create($data + [
                'user_id'     => auth()->id(),
                'status'      => 'pending',
                'total_harga' => ($menit / 60) * $lapangan->harga_per_jam,
            ]);
        });

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat! Menunggu konfirmasi admin.');
    }

    // Detail: tampilkan invoice jika sudah dibayar
    public function show(Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        return $reservasi->pembayaran
            ? redirect()->route('invoice.show', $reservasi)
            : redirect()->route('reservasi.index');
    }

    // Admin: konfirmasi reservasi
    public function konfirmasi(Reservasi $reservasi)
    {
        return $this->ubahStatus($reservasi, 'confirmed', 'Reservasi berhasil dikonfirmasi.');
    }

    // Admin: tolak reservasi
    public function tolak(Reservasi $reservasi)
    {
        return $this->ubahStatus($reservasi, 'rejected', 'Reservasi ditolak.');
    }

    // Batalkan reservasi, hanya jika masih pending
    public function destroy(Reservasi $reservasi)
    {
        $this->pastikanBerhakAkses($reservasi);

        if ($reservasi->status !== 'pending') {
            return back()->with('error', 'Hanya reservasi berstatus pending yang bisa dibatalkan.');
        }

        $reservasi->delete();

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }

    // Bentrok jika jadwal lama beririsan dengan jadwal baru
    private function jadwalBentrok(int $lapanganId, string $tanggal, string $mulai, string $selesai): bool
    {
        return Reservasi::where('lapangan_id', $lapanganId)
            ->whereDate('tanggal_reservasi', $tanggal)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereTime('jam_mulai', '<', "$selesai:00")
            ->whereTime('jam_selesai', '>', "$mulai:00")
            ->exists();
    }

    private function ubahStatus(Reservasi $reservasi, string $status, string $pesan)
    {
        if ($reservasi->status !== 'pending') {
            return back()->with('error', 'Reservasi ini sudah diproses.');
        }

        $reservasi->update(['status' => $status]);

        return back()->with('success', $pesan);
    }

    private function pastikanBerhakAkses(Reservasi $reservasi): void
    {
        $user = auth()->user();

        abort_unless($user->role === 'admin' || (int) $reservasi->user_id === (int) $user->id, 403);
    }

    private function tolakInput(string $kolom, string $pesan): never
    {
        throw ValidationException::withMessages([$kolom => $pesan]);
    }
}