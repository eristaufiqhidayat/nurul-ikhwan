@extends('admin.layout')
@section('title', 'Edit Tabungan Qurban')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.tabungan-qurban.update', $tabungan) }}">
        @method('PUT')
        @include('admin.tabungan_qurban._form')
    </form>
</div></div>
@endsection
