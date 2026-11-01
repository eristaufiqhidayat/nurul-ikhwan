@extends('admin.layout')
@section('title', 'Edit Menu')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.menu.update', $menu) }}">
        @method('PUT')
        @include('admin.menu._form')
    </form>
</div></div>
@endsection
