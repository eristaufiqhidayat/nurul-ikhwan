@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Toko</label>
        <select name="shop_id" class="form-select" required>
            <option value="">-- pilih toko --</option>
            @foreach ($shops as $s)
                <option value="{{ $s->id }}" {{ (old('shop_id', $product->shop_id ?? null) == $s->id) ? 'selected' : '' }}>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- pilih kategori --</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" {{ (old('category_id', $product->category_id ?? null) == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $val => $label)
                <option value="{{ $val }}" {{ (old('status', $product->status ?? 'active') == $val) ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Gambar (nama file/URL)</label>
        <input type="text" name="image" class="form-control" value="{{ old('image', $product->image ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
