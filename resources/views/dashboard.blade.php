<x-app-layout>
    <div class="welcome-banner">
        <h4><i class="fa-solid fa-hand-sparkles"></i> Selamat datang, {{ auth()->user()->name }}!</h4>
        <p>{{ auth()->user()->role === 'admin' ? 'Kelola sistem reservasi lapangan dari sini.' : 'Yuk cari lapangan dan buat reservasi.' }}</p>
    </div>

    {{-- ===== STATISTIK ===== --}}
    <div class="row g-3 mb-4">
        @if(auth()->user()->role === 'admin')
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-3" style="--stat-color:#4F46E5;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-futbol"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['total_lapangan'] }}</div>
                            <div class="stat-label">Total Lapangan</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-3" style="--stat-color:#F59E0B;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['pending'] }}</div>
                            <div class="stat-label">Menunggu Konfirmasi</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-3" style="--stat-color:#10B981;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-check-double"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['confirmed'] }}</div>
                            <div class="stat-label">Reservasi Confirmed</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-3" style="--stat-color:#7C3AED;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
                        <div>
                            <div class="stat-number" style="font-size:1.3rem;">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
                            <div class="stat-label">Total Pendapatan</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-sm-4">
                <div class="card stat-card p-3" style="--stat-color:#F59E0B;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['pending'] }}</div>
                            <div class="stat-label">Menunggu Konfirmasi</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card stat-card p-3" style="--stat-color:#10B981;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-check-double"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['confirmed'] }}</div>
                            <div class="stat-label">Siap Dibayar</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card stat-card p-3" style="--stat-color:#4F46E5;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        <div>
                            <div class="stat-number">{{ $stats['total'] }}</div>
                            <div class="stat-label">Total Riwayat</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ===== MENU CEPAT ===== --}}
    <h6 class="text-muted text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.5px;">Menu Cepat</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('lapangan.index') }}" class="text-decoration-none">
                <div class="card h-100 text-center p-4">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 mx-auto mb-2" style="width:56px;height:56px;">
                        <i class="fa-solid fa-futbol fa-lg text-primary"></i>
                    </span>
                    <h6 class="text-dark mb-1">Lihat Lapangan</h6>
                    <p class="text-muted small mb-0">Cari lapangan yang tersedia</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('reservasi.index') }}" class="text-decoration-none">
                <div class="card h-100 text-center p-4">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 mx-auto mb-2" style="width:56px;height:56px;">
                        <i class="fa-solid fa-clipboard-list fa-lg text-success"></i>
                    </span>
                    <h6 class="text-dark mb-1">{{ auth()->user()->role === 'admin' ? 'Semua Reservasi' : 'Reservasi Saya' }}</h6>
                    <p class="text-muted small mb-0">{{ auth()->user()->role === 'admin' ? 'Konfirmasi reservasi masuk' : 'Lihat riwayat pesanan kamu' }}</p>
                </div>
            </a>
        </div>
        @if(auth()->user()->role === 'admin')
            <div class="col-md-4">
                <a href="{{ route('lapangan.create') }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-4">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 mx-auto mb-2" style="width:56px;height:56px;">
                            <i class="fa-solid fa-plus fa-lg text-warning"></i>
                        </span>
                        <h6 class="text-dark mb-1">Tambah Lapangan</h6>
                        <p class="text-muted small mb-0">Daftarkan lapangan baru</p>
                    </div>
                </a>
            </div>
        @endif
    </div>

    {{-- ===== RESERVASI TERBARU ===== --}}
    <h6 class="text-muted text-uppercase mb-3" style="font-size:.8rem;letter-spacing:.5px;">Reservasi Terbaru</h6>
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        @if(auth()->user()->role === 'admin')<th>Pelanggan</th>@endif
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $r)
                        <tr>
                            @if(auth()->user()->role === 'admin')<td>{{ $r->user->name }}</td>@endif
                            <td>{{ $r->lapangan->nama_lapangan }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tanggal_reservasi)->format('d-m-Y') }}</td>
                            <td>
                                @php $badge = ['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'danger']; @endphp
                                <span class="badge bg-{{ $badge[$r->status] }}">{{ ucfirst($r->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>