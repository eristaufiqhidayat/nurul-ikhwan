@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Role</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $role->name ?? '') }}" required>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.role.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
