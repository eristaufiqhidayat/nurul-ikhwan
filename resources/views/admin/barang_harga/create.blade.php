@extends('admin.layout')
@section('title', 'Tambah Harga Barang')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-harga.store') }}">
        @include('admin.barang_harga._form')
    </form>
</div></div>
@endsection
