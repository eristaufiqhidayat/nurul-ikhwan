@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3">
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total User</div>
            <div class="fs-3 fw-bold">{{ $stats['users'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Produk</div>
            <div class="fs-3 fw-bold">{{ $stats['products'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Barang (Inventori)</div>
            <div class="fs-3 fw-bold">{{ $stats['barang'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Order</div>
            <div class="fs-3 fw-bold">{{ $stats['orders'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Tabungan Qurban</div>
            <div class="fs-3 fw-bold">{{ $stats['tabungan_qurban'] }}</div>
        </div></div>
    </div>
</div>
@endsection
