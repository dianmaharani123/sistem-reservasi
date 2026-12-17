<x-app-layout>
    <h4 class="mb-3"><i class="fa-solid fa-clipboard-list"></i> {{ auth()->user()->role === 'admin' ? 'Semua Reservasi' : 'Riwayat Reservasi Saya' }}</h4>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-light">
                <tr>
                    @if(auth()->user()->role === 'admin')
                        <th>Pelanggan</th>
                    @endif
                    
                    @if(auth()->user()->role === 'admin' && $reservasi->pembayaran?->status_pembayaran === 'menunggu')
                        <form action="{{ route('pembayaran.verifikasi', $reservasi) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-warning">Verifikasi Bayar</button>
                        </form>
                    @endif
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $reservasi)
                    <tr>
                        @if(auth()->user()->role === 'admin')
                            <td>{{ $reservasi->user->name }}</td>
                        @endif
                        <td>{{ $reservasi->lapangan->nama_lapangan }}</td>
                        <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d-m-Y') }}</td>
                        <td>{{ substr($reservasi->jam_mulai,0,5) }} - {{ substr($reservasi->jam_selesai,0,5) }}</td>
                        <td>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $badge = ['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'danger'];
                            @endphp
                            <span class="badge bg-{{ $badge[$reservasi->status] }}">{{ ucfirst($reservasi->status) }}</span>
                        </td>
                        <td>
                            @if(auth()->user()->role === 'admin' && $reservasi->status === 'pending')
                                <form action="{{ route('reservasi.konfirmasi', $reservasi) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i></button>
                                </form>
                                <form action="{{ route('reservasi.tolak', $reservasi) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            @endif

                            @if(auth()->user()->role !== 'admin' && $reservasi->status === 'pending')
                                <form action="{{ route('reservasi.destroy', $reservasi) }}" method="POST" class="d-inline form-hapus">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Batal</button>
                                </form>
                            @endif

                            @if($reservasi->status === 'confirmed' && !$reservasi->pembayaran)
                                <a href="{{ route('pembayaran.create', $reservasi) }}" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-credit-card"></i> Bayar
                                </a>
                            @endif

                            @if($reservasi->pembayaran)
                                <a href="{{ route('invoice.show', $reservasi) }}" class="btn btn-sm btn-outline-success">
                                    <i class="fa-solid fa-receipt"></i> Invoice
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Batalkan reservasi ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, batalkan',
                    cancelButtonText: 'Tidak',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
</x-app-layout>