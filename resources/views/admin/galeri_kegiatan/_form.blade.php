@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Caption / Judul Kegiatan</label>
        <input type="text" name="caption" class="form-control" value="{{ old('caption', $item->caption ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select">
            <option value="kegiatan" {{ (old('kategori', $item->kategori ?? 'kegiatan') == 'kegiatan') ? 'selected' : '' }}>Kegiatan</option>
            <option value="kajian" {{ (old('kategori', $item->kategori ?? 'kegiatan') == 'kajian') ? 'selected' : '' }}>Kajian</option>
        </select>
        <div class="form-text">Menentukan muncul di bagian "Kegiatan" atau "Kajian" di homepage app.</div>
    </div>
    <div class="col-md-1">
        <label class="form-label">Urutan</label>
        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $item->urutan ?? 0) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="aktif" class="form-select">
            <option value="1" {{ (old('aktif', $item->aktif ?? true)) ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ (!old('aktif', $item->aktif ?? true)) ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
    <div class="col-md-12">
        <label class="form-label">Foto {{ isset($item) ? '(biarkan kosong jika tidak diganti)' : '' }}</label>
        <input type="file" name="image" class="form-control" accept="image/*" {{ isset($item) ? '' : 'required' }}>
        @isset($item)
            <img src="{{ asset('storage/galeri/' . $item->image) }}" class="mt-2 rounded" style="max-height:160px;">
        @endisset
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.galeri-kegiatan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
