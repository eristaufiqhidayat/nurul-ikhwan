@extends('admin.layout')
@section('title', 'Tambah Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-masuk.store') }}">
        @include('admin.barang_masuk._form')
    </form>
</div></div>
@endsection
