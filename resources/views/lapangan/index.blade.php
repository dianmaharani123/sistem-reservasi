<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fa-solid fa-futbol"></i> Daftar Lapangan</h4>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('lapangan.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Lapangan
            </a>
        @endif
    </div>

    <div class="row g-3">
        @forelse($lapangans as $lapangan)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($lapangan->foto)
                        <img src="{{ asset('storage/'.$lapangan->foto) }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="{{ $lapangan->nama_lapangan }}">
                    @else
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center" style="height:180px;">
                            <i class="fa-solid fa-image fa-2x text-secondary"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $lapangan->nama_lapangan }}</h5>
                        <p class="text-muted mb-1"><i class="fa-solid fa-tag"></i> {{ $lapangan->jenis_lapangan }}</p>
                        <p class="mb-1"><strong>Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</strong> / jam</p>
                        <span class="badge {{ $lapangan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($lapangan->status) }}
                        </span>
                    </div>
                    <div class="card-footer bg-white d-flex gap-2">
                        @if(auth()->user()->role !== 'admin' && $lapangan->status === 'aktif')
                            <a href="{{ route('reservasi.create', $lapangan) }}" class="btn btn-sm btn-success">
                                <i class="fa-solid fa-calendar-plus"></i> Reservasi
                            </a>
                        @endif
                        <a href="{{ route('lapangan.show', $lapangan) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-eye"></i> Detail
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('lapangan.edit', $lapangan) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('lapangan.destroy', $lapangan) }}" method="POST" class="d-inline form-hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada data lapangan.</p>
        @endforelse
    </div>

    <script>
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin hapus lapangan ini?',
                    text: 'Data yang dihapus tidak bisa dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>