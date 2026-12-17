<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .status { display: inline-block; background: #198754; color: #fff; padding: 4px 12px; border-radius: 4px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        table th { background: #f2f2f2; }
        .info-row { margin-bottom: 5px; }
        .label { color: #888; font-size: 11px; }
        .total { text-align: right; font-weight: bold; font-size: 15px; }
        .footer { margin-top: 30px; text-align: center; font-size: 11px; color: #888; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Invoice Reservasi Lapangan</h2>
        <p>Invoice #{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }} &nbsp; | &nbsp; <span class="status">LUNAS</span></p>
    </div>

    <table>
        <tr>
            <td class="label">Nama Pelanggan</td>
            <td>{{ $reservasi->user->name }}</td>
            <td class="label">Email</td>
            <td>{{ $reservasi->user->email }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $reservasi->lapangan->nama_lapangan }} ({{ $reservasi->lapangan->jenis_lapangan }})</td>
                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d-m-Y') }}</td>
                <td>{{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }}</td>
                <td>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <p class="total">Total Pembayaran: Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>

    <table>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td>{{ $reservasi->pembayaran->metode === 'tunai' ? 'Tunai' : 'Non-tunai (QRIS)' }}</td>
            <td class="label">Tanggal Bayar</td>
            <td>{{ \Carbon\Carbon::parse($reservasi->pembayaran->tanggal_bayar)->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah melakukan reservasi. Tunjukkan invoice ini saat datang ke lapangan.
    </div>
</body>
</html>