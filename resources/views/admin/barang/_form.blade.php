@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barang->kategori ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $barang->satuan ?? '') }}" placeholder="pcs, kg, dus...">
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga Beli</label>
        <input type="number" step="0.01" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga Jual</label>
        <input type="number" step="0.01" name="harga_jual" class="form-control" value="{{ old('harga_jual', $barang->harga_jual ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ old('stok', $barang->stok ?? 0) }}" required>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
