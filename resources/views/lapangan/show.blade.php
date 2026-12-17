<x-app-layout>
    <a href="{{ route('lapangan.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>

    <div class="card">
        @if($lapangan->foto)
            <img src="{{ asset('storage/'.$lapangan->foto) }}" class="card-img-top" style="max-height:300px;object-fit:cover;">
        @endif
        <div class="card-body">
            <h4>{{ $lapangan->nama_lapangan }}</h4>
            <p class="text-muted">{{ $lapangan->jenis_lapangan }}</p>
            <p class="fs-5"><strong>Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</strong> / jam</p>
            <p>{{ $lapangan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            <span class="badge {{ $lapangan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                {{ ucfirst($lapangan->status) }}
            </span>

            @if(auth()->user()->role !== 'admin' && $lapangan->status === 'aktif')
                <div class="mt-3">
                    <a href="{{ route('reservasi.create', $lapangan) }}" class="btn btn-success">
                        <i class="fa-solid fa-calendar-plus"></i> Reservasi Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>