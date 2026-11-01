@extends('admin.layout')
@section('title', 'Tambah Kategori')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.category.store') }}">
        @include('admin.category._form')
    </form>
</div></div>
@endsection
