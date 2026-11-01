@extends('admin.layout')
@section('title', 'Tambah Jadwal Sholat')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.jadwal-sholat.store') }}">
        @include('admin.jadwal_sholat._form')
    </form>
</div></div>
@endsection
