@extends('admin.layout')
@section('title', 'Invoice Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.barang-masuk-inv.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat Invoice</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>#</th><th>Supplier</th><th>Tanggal</th><th>Jumlah Item</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($invoices as $inv)
                <tr>
                    <td>{{ $inv->id }}</td>
                    <td>{{ $inv->supplier->nama ?? '-' }}</td>
                    <td>{{ $inv->tanggal }}</td>
                    <td>{{ $inv->barangMasuk->count() }}</td>
                    <td>
                        <a href="{{ route('admin.barang-masuk-inv.show', $inv) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.barang-masuk-inv.edit', $inv) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.barang-masuk-inv.destroy', $inv) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus invoice ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada invoice.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $invoices->links() }}
</div></div>
@endsection
