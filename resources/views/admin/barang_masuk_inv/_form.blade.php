@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Supplier</label>
        <select name="id_supplier" class="form-select" required>
            <option value="">-- pilih supplier --</option>
            @foreach ($suppliers as $s)
                <option value="{{ $s->id }}" {{ (old('id_supplier', $invoice->id_supplier ?? null) == $s->id) ? 'selected' : '' }}>{{ $s->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $invoice->tanggal ?? '') }}" required>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.barang-masuk-inv.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
