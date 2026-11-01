@extends('admin.layout')
@section('title', 'Edit Laporan Keuangan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.keuangan-masjid.update', $laporan) }}">
        @method('PUT')
        @include('admin.keuangan_masjid._form')
    </form>
</div></div>
@endsection
