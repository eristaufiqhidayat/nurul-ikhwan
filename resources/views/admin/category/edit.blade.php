@extends('admin.layout')
@section('title', 'Edit Kategori')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.category.update', $category) }}">
        @method('PUT')
        @include('admin.category._form')
    </form>
</div></div>
@endsection
