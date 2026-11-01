@extends('admin.layout')
@section('title', 'Tambah Page Info')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.pageinfo.store') }}">
        @include('admin.pageinfo._form')
    </form>
</div></div>
@endsection
