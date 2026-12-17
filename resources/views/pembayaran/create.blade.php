<x-app-layout>
    <h4 class="mb-3"><i class="fa-solid fa-credit-card"></i> Pilih Metode Pembayaran</h4>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="text-muted">Ringkasan Reservasi</h6>
                    <p class="mb-1"><strong>Lapangan:</strong> {{ $reservasi->lapangan->nama_lapangan }}</p>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d-m-Y') }}</p>
                    <p class="mb-1"><strong>Jam:</strong> {{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }}</p>
                    <hr>
                    <p class="mb-0 fs-5"><strong>Total: Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</strong></p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pembayaran.store', $reservasi) }}" method="POST">
                        @csrf

                        <label class="form-label">Pilih Metode Pembayaran</label>

                        <div class="form-check border rounded p-3 mb-2">
                            <input class="form-check-input" type="radio" name="metode" value="tunai" id="tunai" required>
                            <label class="form-check-label w-100" for="tunai">
                                <i class="fa-solid fa-money-bill-wave text-success"></i> Tunai
                                <div class="text-muted small">Bayar langsung di tempat</div>
                            </label>
                        </div>

                        <div class="form-check border rounded p-3 mb-3">
                            <input class="form-check-input" type="radio" name="metode" value="qris" id="qris" required>
                            <label class="form-check-label w-100" for="qris">
                                <i class="fa-solid fa-qrcode text-primary"></i> Non-tunai (QRIS)
                                <div class="text-muted small">Bayar via scan QRIS</div>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-check"></i> Konfirmasi Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>