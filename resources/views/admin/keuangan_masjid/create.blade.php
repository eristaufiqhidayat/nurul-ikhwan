@extends('admin.layout')
@section('title', 'Tambah Laporan Keuangan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.keuangan-masjid.store') }}">
        @include('admin.keuangan_masjid._form')
    </form>
</div></div>
@endsection
