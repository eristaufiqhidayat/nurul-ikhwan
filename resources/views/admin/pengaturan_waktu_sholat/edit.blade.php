@extends('admin.layout')
@section('title', 'Lokasi & Waktu Sholat')
@section('content')
@php($p = $pengaturan)
<div class="card mb-3"><div class="card-body">
    <p class="text-muted small mb-3">
        Waktu sholat di layar TV (<code>/tv-nuris</code>) dihitung otomatis setiap hari dari koordinat masjid di bawah,
        dengan metode Kemenag RI (Subuh 20°, Isya 18°, Ashar Syafi'i, Imsak 10 menit sebelum Subuh, ihtiyat 2 menit).
        Kalau untuk tanggal tertentu ada data di menu <a href="{{ route('admin.jadwal-sholat.index') }}">Jadwal Sholat</a>,
        data manual itu yang dipakai untuk tanggal tersebut.
    </p>

    <form method="POST" action="{{ route('admin.pengaturan-waktu-sholat.update') }}">
        @csrf
        @method('PUT')

        <h6 class="fw-semibold">Lokasi</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Nama lokasi</label>
                <input type="text" name="nama_lokasi" class="form-control" value="{{ old('nama_lokasi', $p->nama_lokasi) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Latitude</label>
                <input type="number" name="latitude" class="form-control" step="0.000001" value="{{ old('latitude', $p->latitude) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Longitude</label>
                <input type="number" name="longitude" class="form-control" step="0.000001" value="{{ old('longitude', $p->longitude) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Zona waktu</label>
                <select name="zona_waktu" class="form-select">
                    @foreach (['7' => 'WIB (UTC+7)', '8' => 'WITA (UTC+8)', '9' => 'WIT (UTC+9)'] as $val => $label)
                        <option value="{{ $val }}" {{ (float) old('zona_waktu', $p->zona_waktu) == (float) $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <div class="form-text">
                    Koordinat bisa diambil dari Google Maps: klik kanan titik masjid, angka pertama = latitude, angka kedua = longitude
                    (Ciputat Timur kira-kira <code>-6.30, 106.76</code>).
                    @if ($p->latitude && $p->longitude)
                        <a href="https://www.google.com/maps?q={{ $p->latitude }},{{ $p->longitude }}" target="_blank" rel="noopener">Lihat titik saat ini di peta</a>.
                    @endif
                </div>
            </div>
        </div>

        <h6 class="fw-semibold">Metode hitung</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-2">
                <label class="form-label">Sudut Subuh (°)</label>
                <input type="number" name="sudut_subuh" class="form-control" step="0.1" value="{{ old('sudut_subuh', $p->sudut_subuh) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Sudut Isya (°)</label>
                <input type="number" name="sudut_isya" class="form-control" step="0.1" value="{{ old('sudut_isya', $p->sudut_isya) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Ashar</label>
                <select name="faktor_ashar" class="form-select">
                    <option value="1" {{ old('faktor_ashar', $p->faktor_ashar) == 1 ? 'selected' : '' }}>Syafi'i (bayangan 1×)</option>
                    <option value="2" {{ old('faktor_ashar', $p->faktor_ashar) == 2 ? 'selected' : '' }}>Hanafi (bayangan 2×)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Imsak (menit sebelum Subuh)</label>
                <input type="number" name="imsak_menit" class="form-control" value="{{ old('imsak_menit', $p->imsak_menit) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Ihtiyat (menit)</label>
                <input type="number" name="ihtiyat_menit" class="form-control" value="{{ old('ihtiyat_menit', $p->ihtiyat_menit) }}" required>
            </div>
        </div>

        <h6 class="fw-semibold">Koreksi per waktu (menit)</h6>
        <p class="form-text mt-0">Untuk menyamakan dengan jadwal resmi/aplikasi lain. Contoh <code>1</code> = 1 menit lebih lambat, <code>-1</code> = 1 menit lebih awal.</p>
        <div class="row g-3 mb-4">
            @foreach (\App\Models\PengaturanWaktuSholat::WAKTU as $kolom => $label)
                <div class="col-6 col-md">
                    <label class="form-label">{{ $label }}</label>
                    <input type="number" name="koreksi_{{ $kolom }}" class="form-control" value="{{ old('koreksi_' . $kolom, $p->{'koreksi_' . $kolom}) }}" min="-30" max="30" required>
                </div>
            @endforeach
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('tv-nuris') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-display"></i> Lihat Layar TV</a>
    </form>
</div></div>

<div class="card"><div class="card-body">
    <h6 class="fw-semibold">Jadwal 7 hari ke depan &middot; {{ $p->nama_lokasi }}</h6>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Tanggal</th>@foreach (\App\Models\PengaturanWaktuSholat::WAKTU as $label)<th>{{ $label }}</th>@endforeach<th></th></tr></thead>
            <tbody>
                @foreach ($pratinjau as $row)
                    <tr class="{{ $loop->first ? 'table-success' : '' }}">
                        <td class="text-nowrap">{{ $row['tanggal']->translatedFormat('D, d M Y') }}</td>
                        @foreach ($row['waktu'] as $jam)
                            <td class="font-monospace">{{ $jam }}</td>
                        @endforeach
                        <td>
                            @if ($row['manual'])
                                <span class="badge bg-warning text-dark" title="Tanggal ini memakai data manual dari menu Jadwal Sholat">manual</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div></div>
@endsection
