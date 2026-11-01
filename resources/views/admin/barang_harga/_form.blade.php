@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
            <option value="">-- pilih barang --</option>
            @foreach ($barangs as $b)
                <option value="{{ $b->id }}" {{ (old('barang_id', $harga->barang_id ?? null) == $b->id) ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $harga->tanggal ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Beli</label>
        <input type="number" step="0.01" name="harga_beli" class="form-control" value="{{ old('harga_beli', $harga->harga_beli ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Jual</label>
        <input type="number" step="0.01" name="harga_jual" class="form-control" value="{{ old('harga_jual', $harga->harga_jual ?? '') }}" required>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.barang-harga.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
