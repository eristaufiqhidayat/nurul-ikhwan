@extends('admin.layout')
@section('title', 'Edit Jadwal Sholat')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.jadwal-sholat.update', $jadwal) }}">
        @method('PUT')
        @include('admin.jadwal_sholat._form')
    </form>
</div></div>
@endsection
