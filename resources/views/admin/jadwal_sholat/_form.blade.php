@csrf
<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($jadwal->tanggal) ? \Illuminate\Support\Carbon::parse($jadwal->tanggal)->format('Y-m-d') : '') }}" required>
    </div>
    @foreach (['imsak' => 'Imsak', 'subuh' => 'Subuh', 'terbit' => 'Terbit', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya'] as $field => $label)
        <div class="col-md-3">
            <label class="form-label">{{ $label }}</label>
            <input type="time" name="{{ $field }}" class="form-control" value="{{ old($field, $jadwal->{$field} ?? '') }}" required>
        </div>
    @endforeach
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.jadwal-sholat.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
