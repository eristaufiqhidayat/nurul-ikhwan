@extends('admin.layout')
@section('title', 'Edit Harga Barang')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-harga.update', $harga) }}">
        @method('PUT')
        @include('admin.barang_harga._form')
    </form>
</div></div>
@endsection
