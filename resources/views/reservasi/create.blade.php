<x-app-layout>
    <h4 class="mb-3"><i class="fa-solid fa-calendar-plus"></i> Buat Reservasi</h4>

    <div class="row">
        <div class="col-md-5 mb-3">
            <div class="card">
                @if($lapangan->foto)
                    <img src="{{ asset('storage/'.$lapangan->foto) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $lapangan->nama_lapangan }}</h5>
                    <p class="text-muted mb-1">{{ $lapangan->jenis_lapangan }}</p>
                    <p class="mb-0"><strong>Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</strong> / jam</p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('reservasi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="lapangan_id" value="{{ $lapangan->id }}">
                        <div class="mb-3">
                            <label class="form-label">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control @error('nama_pemesan') is-invalid @enderror" value="{{ old('nama_pemesan') }}" required>
                            @error('nama_pemesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon') }}" required>
                            @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Reservasi</label>
                            <input type="date" name="tanggal_reservasi" class="form-control @error('tanggal_reservasi') is-invalid @enderror" value="{{ old('tanggal_reservasi') }}" min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_reservasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" value="{{ old('jam_mulai') }}" required>
                                @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" value="{{ old('jam_selesai') }}" required>
                                @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="alert alert-info" id="estimasi-harga" style="display:none;">
                            Estimasi total: <strong id="hasil-harga">Rp 0</strong>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Buat Reservasi</button>
                        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const hargaPerJam = {{ $lapangan->harga_per_jam }};
        const jamMulai = document.getElementById('jam_mulai');
        const jamSelesai = document.getElementById('jam_selesai');
        const box = document.getElementById('estimasi-harga');
        const hasil = document.getElementById('hasil-harga');

        function hitungEstimasi() {
            if (jamMulai.value && jamSelesai.value) {
                const [h1, m1] = jamMulai.value.split(':').map(Number);
                const [h2, m2] = jamSelesai.value.split(':').map(Number);
                const totalJam = (h2 + m2 / 60) - (h1 + m1 / 60);
                if (totalJam > 0) {
                    const total = totalJam * hargaPerJam;
                    hasil.textContent = 'Rp ' + total.toLocaleString('id-ID');
                    box.style.display = 'block';
                } else {
                    box.style.display = 'none';
                }
            }
        }

        jamMulai.addEventListener('change', hitungEstimasi);
        jamSelesai.addEventListener('change', hitungEstimasi);
    </script>
</x-app-layout>