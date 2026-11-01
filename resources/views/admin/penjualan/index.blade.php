@extends('admin.layout')
@section('title', 'Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.penjualan.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Penjualan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>#</th><th>Pembeli</th><th>Tanggal</th><th class="text-end">Total</th><th class="text-end">Margin</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($penjualans as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->pembeli->nama ?? '-' }}</td>
                    <td>{{ $p->tanggal }}</td>
                    <td class="text-end">{{ number_format($p->total,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($p->margin_total,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.penjualan.show', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.penjualan.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.penjualan.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus penjualan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penjualan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $penjualans->links() }}
</div></div>
@endsection
