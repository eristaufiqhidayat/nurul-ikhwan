@extends('admin.layout')
@section('title', 'Tambah Menu')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.menu.store') }}">
        @include('admin.menu._form')
    </form>
</div></div>
@endsection
