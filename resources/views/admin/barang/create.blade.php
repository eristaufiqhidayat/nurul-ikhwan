@extends('admin.layout')
@section('title', 'Tambah Barang')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang.store') }}">
        @include('admin.barang._form')
    </form>
</div></div>
@endsection
