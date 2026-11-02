@csrf
<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label">Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $item->title ?? '') }}" required>
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $item->description ?? '') }}</textarea>
    </div>
    <div class="col-md-12">
        <label class="form-label">Foto {{ isset($item) ? '(biarkan kosong jika tidak diganti)' : '(opsional)' }}</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @isset($item)
            @if ($item->image_url)
                <img src="{{ $item->image_url }}" class="mt-2 rounded" style="max-height:140px;">
            @endif
        @endisset
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.sekilas-info.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
