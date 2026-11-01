@extends('admin.layout')
@section('title', 'Tambah Tabungan Qurban')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.tabungan-qurban.store') }}">
        @include('admin.tabungan_qurban._form')
    </form>
</div></div>
@endsection
