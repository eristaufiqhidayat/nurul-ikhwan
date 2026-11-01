@extends('admin.layout')
@section('title', 'Keranjang #' . $cart->id)
@section('content')
<div class="card"><div class="card-body">
    <p><strong>User ID:</strong> {{ $cart->user_id }}</p>
    <table class="table table-sm">
        <thead><tr><th>Produk</th><th>Qty</th><th class="text-end">Harga</th></tr></thead>
        <tbody>
        @foreach ($cart->items as $it)
            <tr>
                <td>{{ $it->product->name ?? '-' }}</td>
                <td>{{ $it->quantity }}</td>
                <td class="text-end">{{ number_format($it->price,0,',','.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.cart.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div></div>
@endsection
