@extends('admin.layout')
@section('title', 'Tambah Pembeli')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.pembeli.store') }}">
        @include('admin.pembeli._form')
    </form>
</div></div>
@endsection
