@extends('admin.layout')
@section('title', 'Tambah Produk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.product.store') }}">
        @include('admin.product._form')
    </form>
</div></div>
@endsection
