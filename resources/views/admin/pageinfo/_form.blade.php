@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $pageInfo->title ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $pageInfo->category ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Icon</label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $pageInfo->icon ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar (nama file/URL)</label>
        <input type="text" name="image" class="form-control" value="{{ old('image', $pageInfo->image ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $pageInfo->description ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.pageinfo.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
