@extends('admin.layout')
@section('title', 'Tambah Detail Penjualan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.detail-penjualan.store') }}">
        @include('admin.detail_penjualan._form')
    </form>
</div></div>
@endsection
