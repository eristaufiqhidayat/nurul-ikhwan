@extends('admin.layout')
@section('title', 'Edit Produk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.product.update', $product) }}">
        @method('PUT')
        @include('admin.product._form')
    </form>
</div></div>
@endsection
