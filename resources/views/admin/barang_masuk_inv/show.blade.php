@extends('admin.layout')
@section('title', 'Detail Invoice')
@section('content')
<div class="card mb-3"><div class="card-body">
    <p><strong>Supplier:</strong> {{ $invoice->supplier->nama ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $invoice->tanggal }}</p>
</div></div>

<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <h6 class="mb-0">Item Barang Masuk</h6>
        <a href="{{ route('admin.barang-masuk.create', ['id_inv' => $invoice->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Item</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Barang</th><th>Jumlah</th><th>Tanggal Masuk</th><th class="text-end">Harga Beli</th><th>Supplier</th></tr></thead>
            <tbody>
            @forelse ($invoice->barangMasuk as $bm)
                <tr>
                    <td>{{ $bm->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $bm->jumlah }}</td>
                    <td>{{ $bm->tanggal_masuk }}</td>
                    <td class="text-end">{{ number_format($bm->harga_beli,0,',','.') }}</td>
                    <td>{{ $bm->supplier }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada item.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ route('admin.barang-masuk-inv.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div></div>
@endsection
