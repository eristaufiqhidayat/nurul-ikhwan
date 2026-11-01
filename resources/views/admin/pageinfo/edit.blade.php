@extends('admin.layout')
@section('title', 'Edit Page Info')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.pageinfo.update', $pageInfo) }}">
        @method('PUT')
        @include('admin.pageinfo._form')
    </form>
</div></div>
@endsection
