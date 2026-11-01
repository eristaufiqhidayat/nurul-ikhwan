@extends('admin.layout')
@section('title', 'Barang')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <form class="d-flex" method="GET">
                <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama barang" value="{{ request('q') }}">
                <button class="btn btn-sm btn-outline-secondary">Cari</button>
            </form>
            <a href="{{ route('admin.barang.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">Stok</th>
                        <th style="width:110px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->kategori }}</td>
                        <td>{{ $barang->satuan }}</td>
                        <td class="text-end">{{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-end">{{ $barang->stok }}</td>
                        <td>
                            <a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data barang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $barangs->links() }}
    </div>
</div>
@endsection
