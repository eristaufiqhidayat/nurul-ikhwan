@extends('admin.layout')
@section('title', 'Tambah Toko')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.shop.store') }}">
        @include('admin.shop._form')
    </form>
</div></div>
@endsection
