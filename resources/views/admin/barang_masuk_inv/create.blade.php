@extends('admin.layout')
@section('title', 'Buat Invoice Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-masuk-inv.store') }}">
        @include('admin.barang_masuk_inv._form')
    </form>
</div></div>
@endsection
