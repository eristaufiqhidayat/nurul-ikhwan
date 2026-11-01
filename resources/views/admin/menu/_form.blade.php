@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $menu->title ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Route (path)</label>
        <input type="text" name="route" class="form-control" value="{{ old('route', $menu->route ?? '') }}" placeholder="/dashboard">
    </div>
    <div class="col-md-4">
        <label class="form-label">Icon (opsional)</label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $menu->icon ?? '') }}" placeholder="bi-house">
    </div>
    <div class="col-md-4">
        <label class="form-label">Menu Induk</label>
        <select name="parent_id" class="form-select">
            <option value="">-- tidak ada --</option>
            @foreach ($parents as $p)
                <option value="{{ $p->id }}" {{ (old('parent_id', $menu->parent_id ?? null) == $p->id) ? 'selected' : '' }}>{{ $p->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Urutan</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $menu->order ?? 0) }}">
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
