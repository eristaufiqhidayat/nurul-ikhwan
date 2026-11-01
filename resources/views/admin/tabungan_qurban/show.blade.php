@extends('admin.layout')
@section('title', 'Detail Tabungan Qurban')
@section('content')
<div class="card mb-3"><div class="card-body">
    <p><strong>Jamaah:</strong> {{ $tabungan->jamaah->name ?? '-' }}</p>
    <p><strong>Tahun:</strong> {{ $tabungan->tahun_qurban }}</p>
    <p><strong>Target Hewan:</strong> {{ $tabungan->target_hewan }}</p>
    <p><strong>Target Nominal:</strong> {{ number_format($tabungan->target_nominal,0,',','.') }}</p>
    <p><strong>Total Setoran:</strong> {{ number_format($tabungan->total_setoran,0,',','.') }}</p>
    <p><strong>Status:</strong> {{ $tabungan->status }}</p>
</div></div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h6>Tambah Setoran</h6>
            <form method="POST" action="{{ route('admin.tabungan-qurban.setoran', $tabungan) }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nominal</label>
                    <input type="number" step="0.01" name="nominal" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Metode</label>
                    <input type="text" name="metode" class="form-control" placeholder="Tunai / Transfer">
                </div>
                <div class="mb-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>
                <button class="btn btn-primary btn-sm">Simpan Setoran</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-7">
        <div class="card"><div class="card-body">
            <h6>Riwayat Setoran</h6>
            <table class="table table-sm">
                <thead><tr><th>Tanggal</th><th class="text-end">Nominal</th><th>Metode</th><th>Keterangan</th><th></th></tr></thead>
                <tbody>
                @forelse ($tabungan->detail as $d)
                    <tr>
                        <td>{{ $d->tanggal }}</td>
                        <td class="text-end">{{ number_format($d->nominal,0,',','.') }}</td>
                        <td>{{ $d->metode }}</td>
                        <td>{{ $d->keterangan }}</td>
                        <td>
                            <form action="{{ route('admin.tabungan-qurban.detail.destroy', $d) }}" method="POST" onsubmit="return confirm('Hapus setoran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada setoran.</td></tr>
                @endforelse
                </tbody>
            </table>
            <a href="{{ route('admin.tabungan-qurban.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div></div>
    </div>
</div>
@endsection
