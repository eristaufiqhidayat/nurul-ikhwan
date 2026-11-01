@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori Induk (opsional)</label>
        <select name="parent_id" class="form-select">
            <option value="">-- tidak ada --</option>
            @foreach ($parents as $p)
                <option value="{{ $p->id }}" {{ (old('parent_id', $category->parent_id ?? null) == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
