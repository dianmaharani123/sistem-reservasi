<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h4><i class="fa-solid fa-receipt"></i> Invoice Reservasi</h4>
       <a href="{{ route('invoice.pdf', $reservasi) }}" class="btn btn-outline-primary">
    <i class="fa-solid fa-file-pdf"></i> Cetak
</a>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
                <div>
                    <h5 class="mb-0"><i class="fa-solid fa-futbol"></i> Reservasi Lapangan</h5>
                    <small class="text-muted">Invoice #{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-success fs-6">LUNAS</span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <small class="text-muted">Nama Pelanggan</small>
                    <p class="mb-0 fw-bold">{{ $reservasi->user->name }}</p>
                </div>
                <div class="col-6">
                    <small class="text-muted">Email</small>
                    <p class="mb-0 fw-bold">{{ $reservasi->user->email }}</p>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th class="text-end">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $reservasi->lapangan->nama_lapangan }} ({{ $reservasi->lapangan->jenis_lapangan }})</td>
                        <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d-m-Y') }}</td>
                        <td>{{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }}</td>
                        <td class="text-end">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Pembayaran</th>
                        <th class="text-end">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

            <div class="row mt-3">
                <div class="col-6">
                    <small class="text-muted">Metode Pembayaran</small>
                    <p class="mb-0 fw-bold text-capitalize">
                        <i class="fa-solid {{ $reservasi->pembayaran->metode === 'tunai' ? 'fa-money-bill-wave' : 'fa-qrcode' }}"></i>
                        {{ $reservasi->pembayaran->metode === 'tunai' ? 'Tunai' : 'Non-tunai (QRIS)' }}
                    </p>
                </div>
                <div class="col-6">
                    <small class="text-muted">Tanggal Bayar</small>
                    <p class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($reservasi->pembayaran->tanggal_bayar)->format('d-m-Y H:i') }}</p>
                </div>
            </div>

            <hr class="mt-4">
            <p class="text-center text-muted small mb-0">Terima kasih telah melakukan reservasi. Tunjukkan invoice ini saat datang ke lapangan.</p>
        </div>
    </div>

    <style>
        @media print {
            .no-print, nav, .navbar { display: none !important; }
        }
    </style>
</x-app-layout>