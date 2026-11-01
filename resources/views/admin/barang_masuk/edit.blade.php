@extends('admin.layout')
@section('title', 'Edit Barang Masuk')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang-masuk.update', $item) }}">
        @method('PUT')
        @include('admin.barang_masuk._form')
    </form>
</div></div>
@endsection
