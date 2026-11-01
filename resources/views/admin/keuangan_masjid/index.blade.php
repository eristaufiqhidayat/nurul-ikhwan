@extends('admin.layout')
@section('title', 'Laporan Keuangan Masjid')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.keuangan-masjid.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Laporan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Periode</th><th class="text-end">Infaq Jumat</th><th class="text-end">Donasi Lain</th><th class="text-end">Pengeluaran</th><th class="text-end">Saldo Akhir</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($laporans as $l)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($l->periode)->translatedFormat('F Y') }}</td>
                    <td class="text-end">{{ number_format($l->infaq_jumat,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($l->donasi_lain,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($l->pengeluaran,0,',','.') }}</td>
                    <td class="text-end fw-bold">{{ number_format($l->saldo_akhir,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.keuangan-masjid.edit', $l) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.keuangan-masjid.destroy', $l) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan keuangan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $laporans->links() }}
    <p class="text-muted small mt-2">Catatan: laporan dengan <code>periode</code> terbaru (paling akhir) yang akan tampil otomatis di layar TV (<code>/tv-nuris</code>).</p>
</div></div>
@endsection
