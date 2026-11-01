@extends('admin.layout')
@section('title', 'Detail Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.detail-penjualan.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Detail</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Penjualan #</th><th>Barang</th><th>Jumlah</th><th class="text-end">Harga Jual</th><th class="text-end">Margin</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($details as $d)
                <tr>
                    <td>{{ $d->penjualan_id }} ({{ $d->penjualan->pembeli->nama ?? '-' }})</td>
                    <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td class="text-end">{{ number_format($d->harga_jual,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($d->margin,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.detail-penjualan.edit', $d) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.detail-penjualan.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus detail ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $details->links() }}
</div></div>
@endsection
