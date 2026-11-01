@extends('admin.layout')
@section('title', 'Produk')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama produk" value="{{ request('q') }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Nama</th><th>Toko</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th>Status</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->shop->name ?? '-' }}</td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td class="text-end">{{ number_format($p->price,0,',','.') }}</td>
                    <td class="text-end">{{ $p->stock }}</td>
                    <td><span class="badge bg-{{ $p->status === 'active' ? 'success' : 'secondary' }}">{{ $p->status }}</span></td>
                    <td>
                        <a href="{{ route('admin.product.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.product.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div></div>
@endsection
