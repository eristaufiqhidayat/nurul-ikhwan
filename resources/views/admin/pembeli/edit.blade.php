@extends('admin.layout')
@section('title', 'Edit Pembeli')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.pembeli.update', $pembeli) }}">
        @method('PUT')
        @include('admin.pembeli._form')
    </form>
</div></div>
@endsection
