@extends('admin.layout')
@section('title', 'Tambah Role')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.role.store') }}">
        @include('admin.role._form')
    </form>
</div></div>
@endsection
