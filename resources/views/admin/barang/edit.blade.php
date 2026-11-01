@extends('admin.layout')
@section('title', 'Edit Barang')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.barang.update', $barang) }}">
        @method('PUT')
        @include('admin.barang._form')
    </form>
</div></div>
@endsection
