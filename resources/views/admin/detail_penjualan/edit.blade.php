@extends('admin.layout')
@section('title', 'Edit Detail Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.detail-penjualan.update', $detail) }}">
        @method('PUT')
        @include('admin.detail_penjualan._form')
    </form>
</div></div>
@endsection
