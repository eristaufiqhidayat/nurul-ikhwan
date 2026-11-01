@extends('admin.layout')
@section('title', 'Edit Toko')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.shop.update', $shop) }}">
        @method('PUT')
        @include('admin.shop._form')
    </form>
</div></div>
@endsection
