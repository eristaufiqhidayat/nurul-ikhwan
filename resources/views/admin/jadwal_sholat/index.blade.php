@extends('admin.layout')
@section('title', 'Jadwal Sholat')
@section('content')
<div class="alert alert-info small">
    Waktu sholat di layar TV dihitung otomatis dari <a href="{{ route('admin.pengaturan-waktu-sholat.edit') }}">Lokasi &amp; Waktu Sholat</a>.
    Isi jadwal di sini hanya untuk tanggal yang ingin diatur manual; tanggal itu akan memakai data manual.
</div>
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.jadwal-sholat.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Jadwal</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Tanggal</th><th>Imsak</th><th>Subuh</th><th>Terbit</th><th>Dzuhur</th><th>Ashar</th><th>Maghrib</th><th>Isya</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($jadwals as $j)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($j->tanggal)->translatedFormat('d M Y') }}</td>
                    <td>{{ $j->imsak }}</td>
                    <td>{{ $j->subuh }}</td>
                    <td>{{ $j->terbit }}</td>
                    <td>{{ $j->dzuhur }}</td>
                    <td>{{ $j->ashar }}</td>
                    <td>{{ $j->maghrib }}</td>
                    <td>{{ $j->isya }}</td>
                    <td>
                        <a href="{{ route('admin.jadwal-sholat.edit', $j) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.jadwal-sholat.destroy', $j) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada jadwal sholat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $jadwals->links() }}
</div></div>
@endsection
