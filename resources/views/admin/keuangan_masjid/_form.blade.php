@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Periode (tanggal awal bulan)</label>
        <input type="date" name="periode" class="form-control" value="{{ old('periode', isset($laporan->periode) ? \Illuminate\Support\Carbon::parse($laporan->periode)->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Infaq Jumat</label>
        <input type="number" step="0.01" name="infaq_jumat" class="form-control" value="{{ old('infaq_jumat', $laporan->infaq_jumat ?? 0) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Donasi Lain</label>
        <input type="number" step="0.01" name="donasi_lain" class="form-control" value="{{ old('donasi_lain', $laporan->donasi_lain ?? 0) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Pengeluaran Bulan Ini</label>
        <input type="number" step="0.01" name="pengeluaran" class="form-control" value="{{ old('pengeluaran', $laporan->pengeluaran ?? 0) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Saldo Akhir Kas</label>
        <input type="number" step="0.01" name="saldo_akhir" class="form-control" value="{{ old('saldo_akhir', $laporan->saldo_akhir ?? 0) }}" required>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.keuangan-masjid.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
