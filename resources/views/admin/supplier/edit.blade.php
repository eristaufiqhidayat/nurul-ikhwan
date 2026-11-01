@extends('admin.layout')
@section('title', 'Edit Supplier')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.supplier.update', $supplier) }}">
        @method('PUT')
        @include('admin.supplier._form')
    </form>
</div></div>
@endsection
