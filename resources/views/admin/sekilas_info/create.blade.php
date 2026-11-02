@extends('admin.layout')
@section('title', 'Tambah Sekilas Info')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.sekilas-info.store') }}" enctype="multipart/form-data">
        @include('admin.sekilas_info._form')
    </form>
</div></div>
@endsection
