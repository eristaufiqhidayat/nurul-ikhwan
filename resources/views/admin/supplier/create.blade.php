@extends('admin.layout')
@section('title', 'Tambah Supplier')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.supplier.store') }}">
        @include('admin.supplier._form')
    </form>
</div></div>
@endsection
