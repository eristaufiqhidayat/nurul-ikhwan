@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Invoice</label>
        <select name="id_inv" class="form-select" required>
            <option value="">-- pilih invoice --</option>
            @foreach ($invoices as $inv)
                <option value="{{ $inv->id }}" {{ (old('id_inv', $item->id_inv ?? ($selectedInv ?? null)) == $inv->id) ? 'selected' : '' }}>
                    #{{ $inv->id }} - {{ $inv->supplier->nama ?? '-' }} ({{ $inv->tanggal }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
            <option value="">-- pilih barang --</option>
            @foreach ($barangs as $b)
                <option value="{{ $b->id }}" {{ (old('barang_id', $item->barang_id ?? null) == $b->id) ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $item->jumlah ?? 1) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $item->tanggal_masuk ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" step="0.01" name="harga_beli" class="form-control" value="{{ old('harga_beli', $item->harga_beli ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Nama Supplier (teks)</label>
        <input type="text" name="supplier" class="form-control" value="{{ old('supplier', $item->supplier ?? '') }}">
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.barang-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
