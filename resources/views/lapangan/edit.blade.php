<x-app-layout>
    <h4 class="mb-3"><i class="fa-solid fa-pen"></i> Edit Lapangan</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('lapangan.update', $lapangan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>
                </div>

                @if($lapangan->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$lapangan->foto) }}" style="height:100px;" class="rounded">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (kosongkan jika tidak diubah)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ $lapangan->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $lapangan->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update</button>
                <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>