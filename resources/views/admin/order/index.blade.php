@extends('admin.layout')
@section('title', 'Order')
@section('content')
<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>#</th><th>Penerima</th><th class="text-end">Total</th><th>Status</th><th>Pembayaran</th><th style="width:90px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->address->receiver_name ?? '-' }}</td>
                    <td class="text-end">{{ number_format($o->total_amount,0,',','.') }}</td>
                    <td><span class="badge bg-info text-dark">{{ $o->status }}</span></td>
                    <td><span class="badge bg-secondary">{{ $o->payment_status }}</span></td>
                    <td>
                        <a href="{{ route('admin.order.show', $o) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada order.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div></div>
@endsection
