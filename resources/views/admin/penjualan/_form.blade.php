@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Pembeli</label>
        <select name="pembeli_id" class="form-select" required>
            <option value="">-- pilih pembeli --</option>
            @foreach ($pembelis as $pb)
                <option value="{{ $pb->id }}" {{ (old('pembeli_id', $penjualan->pembeli_id ?? null) == $pb->id) ? 'selected' : '' }}>{{ $pb->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $penjualan->tanggal ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Total</label>
        <input type="number" step="0.01" name="total" class="form-control" value="{{ old('total', $penjualan->total ?? 0) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Margin Total</label>
        <input type="number" step="0.01" name="margin_total" class="form-control" value="{{ old('margin_total', $penjualan->margin_total ?? 0) }}">
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
