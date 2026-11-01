@extends('admin.layout')
@section('title', 'Edit Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.penjualan.update', $penjualan) }}">
        @method('PUT')
        @include('admin.penjualan._form')
    </form>
</div></div>
@endsection
