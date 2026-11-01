@extends('admin.layout')
@section('title', 'Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.barang-masuk.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Item</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Barang</th><th>Jumlah</th><th>Tanggal Masuk</th><th class="text-end">Harga Beli</th><th>Supplier</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $it)
                <tr>
                    <td>{{ $it->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $it->jumlah }}</td>
                    <td>{{ $it->tanggal_masuk }}</td>
                    <td class="text-end">{{ number_format($it->harga_beli,0,',','.') }}</td>
                    <td>{{ $it->supplier }}</td>
                    <td>
                        <a href="{{ route('admin.barang-masuk.edit', $it) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.barang-masuk.destroy', $it) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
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
    {{ $items->links() }}
</div></div>
@endsection
