@extends('admin.layout')
@section('title', 'Tambah Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.penjualan.store') }}">
        @include('admin.penjualan._form')
    </form>
</div></div>
@endsection
