@extends('admin.layout')
@section('title', 'Edit Invoice Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-masuk-inv.update', $invoice) }}">
        @method('PUT')
        @include('admin.barang_masuk_inv._form')
    </form>
</div></div>
@endsection
