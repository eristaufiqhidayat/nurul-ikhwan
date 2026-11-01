@extends('admin.layout')
@section('title', 'Tabungan Qurban')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.tabungan-qurban.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Tabungan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Jamaah</th><th>Tahun</th><th>Target Hewan</th><th class="text-end">Target Nominal</th><th class="text-end">Total Setoran</th><th>Status</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($tabungans as $t)
                <tr>
                    <td>{{ $t->jamaah->name ?? '-' }}</td>
                    <td>{{ $t->tahun_qurban }}</td>
                    <td>{{ $t->target_hewan }}</td>
                    <td class="text-end">{{ number_format($t->target_nominal,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($t->total_setoran,0,',','.') }}</td>
                    <td><span class="badge bg-info text-dark">{{ $t->status }}</span></td>
                    <td>
                        <a href="{{ route('admin.tabungan-qurban.show', $t) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.tabungan-qurban.edit', $t) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.tabungan-qurban.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tabungan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $tabungans->links() }}
</div></div>
@endsection
