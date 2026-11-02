@extends('admin.layout')
@section('title', 'Edit Sekilas Info')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.sekilas-info.update', $item) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.sekilas_info._form')
    </form>
</div></div>
@endsection
