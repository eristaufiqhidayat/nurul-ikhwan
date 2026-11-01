@extends('admin.layout')
@section('title', 'Order #' . $order->id)
@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h6>Alamat Pengiriman</h6>
            @if ($order->address)
                <p class="mb-1">{{ $order->address->receiver_name }} &middot; {{ $order->address->phone }}</p>
                <p class="mb-0 text-muted">{{ $order->address->address }}, {{ $order->address->city }} {{ $order->address->postal_code }}</p>
            @else
                <p class="text-muted">Tidak ada data alamat.</p>
            @endif
        </div></div>

        <div class="card mt-3"><div class="card-body">
            <h6>Ubah Status</h6>
            <form method="POST" action="{{ route('admin.order.update', $order) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Status Order</label>
                    <select name="status" class="form-select">
                        @foreach (['pending','processing','shipped','completed','cancelled'] as $st)
                            <option value="{{ $st }}" {{ ($order->status == $st) ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="payment_status" class="form-select">
                        @foreach (['unpaid','paid','refunded'] as $st)
                            <option value="{{ $st }}" {{ ($order->payment_status == $st) ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary btn-sm">Simpan</button>
            </form>
        </div></div>
    </div>

    <div class="col-md-7">
        <div class="card"><div class="card-body">
            <h6>Item Order</h6>
            <table class="table table-sm">
                <thead><tr><th>Produk</th><th>Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach ($order->items as $it)
                    <tr>
                        <td>{{ $it->product->name ?? '-' }}</td>
                        <td>{{ $it->quantity }}</td>
                        <td class="text-end">{{ number_format($it->price,0,',','.') }}</td>
                        <td class="text-end">{{ number_format($it->subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Total</th><th class="text-end">{{ number_format($order->total_amount,0,',','.') }}</th></tr>
                </tfoot>
            </table>
            <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div></div>
    </div>
</div>
@endsection
