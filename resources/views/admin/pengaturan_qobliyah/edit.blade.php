@extends('admin.layout')
@section('title', 'Hitung Mundur Qobliyah')
@section('content')
<div class="card"><div class="card-body">
    <p class="text-muted small">
        Setelah azan, layar TV (<code>/tv-nuris</code>) menampilkan popup hitung mundur jeda sholat sunnah qobliyah.
        Atur lamanya per waktu sholat di sini. Boleh pecahan menit, misalnya <code>12.8</code> = 12 menit 48 detik.
        Pada hari Jumat, popup untuk Dzuhur tetap tidak ditampilkan (waktu sholat Jumat).
    </p>

    <form method="POST" action="{{ route('admin.pengaturan-qobliyah.update') }}">
        @csrf
        @method('PUT')

        <div class="table-responsive">
            <table class="table align-middle mb-0" style="max-width: 640px;">
                <thead>
                    <tr>
                        <th>Waktu Sholat</th>
                        <th style="width: 180px;">Durasi (menit)</th>
                        <th style="width: 110px;">Tampil di TV</th>
                        <th class="text-muted small fw-normal">Hitung mundur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengaturan as $p)
                        @php
                            $menit = old("menit.{$p->waktu}", rtrim(rtrim(number_format($p->menit, 2, '.', ''), '0'), '.'));
                            $aktif = old("aktif.{$p->waktu}", $p->aktif ? '1' : '0') == '1';
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $p->waktu }}</td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="menit[{{ $p->waktu }}]" class="form-control js-menit"
                                           value="{{ $menit }}" min="1" max="60" step="0.1" required>
                                    <span class="input-group-text">menit</span>
                                </div>
                            </td>
                            <td>
                                <input type="hidden" name="aktif[{{ $p->waktu }}]" value="0">
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="aktif[{{ $p->waktu }}]" value="1" {{ $aktif ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-muted small font-monospace js-preview">-</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('tv-nuris') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-display"></i> Lihat Layar TV</a>
        </div>
    </form>
</div></div>
@endsection

@section('scripts')
<script>
// Pratinjau menit -> mm:ss seperti yang tampil di popup TV
document.querySelectorAll('.js-menit').forEach(function (input) {
    var preview = input.closest('tr').querySelector('.js-preview');
    function render() {
        var v = parseFloat(input.value);
        if (isNaN(v) || v <= 0) { preview.textContent = '-'; return; }
        var detik = Math.round(v * 60);
        preview.textContent = String(Math.floor(detik / 60)).padStart(2, '0') + ':' + String(detik % 60).padStart(2, '0');
    }
    input.addEventListener('input', render);
    render();
});
</script>
@endsection
