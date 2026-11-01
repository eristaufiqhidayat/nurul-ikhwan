@extends('admin.layout')
@section('title', 'Edit Role')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.role.update', $role) }}">
        @method('PUT')
        @include('admin.role._form')
    </form>
</div></div>
@endsection
