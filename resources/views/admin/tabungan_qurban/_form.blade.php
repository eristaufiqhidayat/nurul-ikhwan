@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Jamaah (User)</label>
        <select name="jamaah_id" class="form-select" required>
            <option value="">-- pilih jamaah --</option>
            @foreach ($jamaahs as $j)
                <option value="{{ $j->id }}" {{ (old('jamaah_id', $tabungan->jamaah_id ?? null) == $j->id) ? 'selected' : '' }}>{{ $j->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tahun Qurban</label>
        <input type="number" name="tahun_qurban" class="form-control" value="{{ old('tahun_qurban', $tabungan->tahun_qurban ?? date('Y')) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Target Hewan</label>
        <input type="text" name="target_hewan" class="form-control" value="{{ old('target_hewan', $tabungan->target_hewan ?? '') }}" placeholder="Kambing, Sapi (1/7), dll">
    </div>
    <div class="col-md-6">
        <label class="form-label">Target Nominal</label>
        <input type="number" step="0.01" name="target_nominal" class="form-control" value="{{ old('target_nominal', $tabungan->target_nominal ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['berjalan' => 'Berjalan', 'lunas' => 'Lunas', 'batal' => 'Batal'] as $val => $label)
                <option value="{{ $val }}" {{ (old('status', $tabungan->status ?? 'berjalan') == $val) ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.tabungan-qurban.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
