@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Toko</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $shop->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Pemilik (User)</label>
        <select name="user_id" class="form-select" required>
            <option value="">-- pilih user --</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}" {{ (old('user_id', $shop->user_id ?? null) == $u->id) ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Logo (nama file/URL)</label>
        <input type="text" name="logo" class="form-control" value="{{ old('logo', $shop->logo ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $shop->description ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.shop.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
