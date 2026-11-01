@extends('admin.layout')
@section('title', 'Tambah Foto Kegiatan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.galeri-kegiatan.store') }}" enctype="multipart/form-data">
        @include('admin.galeri_kegiatan._form')
    </form>
</div></div>
@endsection
