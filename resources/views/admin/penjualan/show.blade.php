@extends('admin.layout')
@section('title', 'Detail Penjualan #' . $penjualan->id)
@section('content')
<div class="card mb-3"><div class="card-body">
    <p><strong>Pembeli:</strong> {{ $penjualan->pembeli->nama ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $penjualan->tanggal }}</p>
    <p><strong>Total:</strong> {{ number_format($penjualan->total,0,',','.') }}</p>
    <p><strong>Margin Total:</strong> {{ number_format($penjualan->margin_total,0,',','.') }}</p>
</div></div>

<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <h6 class="mb-0">Detail Barang</h6>
        <a href="{{ route('admin.detail-penjualan.create', ['penjualan_id' => $penjualan->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Detail</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Barang</th><th>Jumlah</th><th class="text-end">Harga Jual</th><th class="text-end">Harga Beli</th><th class="text-end">Margin</th></tr></thead>
            <tbody>
            @forelse ($penjualan->details as $d)
                <tr>
                    <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td class="text-end">{{ number_format($d->harga_jual,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($d->harga_beli,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($d->margin,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada detail.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div></div>
@endsection
