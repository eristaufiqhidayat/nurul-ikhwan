@extends('admin.layout')
@section('title', 'Edit Foto Kegiatan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.galeri-kegiatan.update', $item) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.galeri_kegiatan._form')
    </form>
</div></div>
@endsection
