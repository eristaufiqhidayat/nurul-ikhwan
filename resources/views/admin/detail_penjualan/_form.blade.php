@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Penjualan</label>
        <select name="penjualan_id" class="form-select" required>
            <option value="">-- pilih penjualan --</option>
            @foreach ($penjualans as $pj)
                <option value="{{ $pj->id }}" {{ (old('penjualan_id', $detail->penjualan_id ?? ($selectedPenjualan ?? null)) == $pj->id) ? 'selected' : '' }}>
                    #{{ $pj->id }} - {{ $pj->pembeli->nama ?? '-' }} ({{ $pj->tanggal }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
            <option value="">-- pilih barang --</option>
            @foreach ($barangs as $b)
                <option value="{{ $b->id }}" {{ (old('barang_id', $detail->barang_id ?? null) == $b->id) ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $detail->jumlah ?? 1) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Jual</label>
        <input type="number" step="0.01" name="harga_jual" class="form-control" value="{{ old('harga_jual', $detail->harga_jual ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" step="0.01" name="harga_beli" class="form-control" value="{{ old('harga_beli', $detail->harga_beli ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Margin</label>
        <input type="number" step="0.01" name="margin" class="form-control" value="{{ old('margin', $detail->margin ?? 0) }}">
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.detail-penjualan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
