@extends('admin.layout')
@section('title', 'Keranjang')
@section('content')
<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>#</th><th>User ID</th><th>Jumlah Item</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($carts as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->user_id }}</td>
                    <td>{{ $c->items->count() }}</td>
                    <td>
                        <a href="{{ route('admin.cart.show', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form action="{{ route('admin.cart.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus keranjang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada keranjang.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $carts->links() }}
</div></div>
@endsection
