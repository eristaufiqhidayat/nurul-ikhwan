@extends('admin.layout')
@section('title', 'Harga Barang')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.barang-harga.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Harga</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Barang</th><th>Tanggal</th><th class="text-end">Harga Beli</th><th class="text-end">Harga Jual</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($hargas as $h)
                <tr>
                    <td>{{ $h->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $h->tanggal }}</td>
                    <td class="text-end">{{ number_format($h->harga_beli,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($h->harga_jual,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.barang-harga.edit', $h) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.barang-harga.destroy', $h) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $hargas->links() }}
</div></div>
@endsection
