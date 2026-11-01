@extends('admin.layout')
@section('title', 'Kelola Menu - ' . $role->name)
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.menu-role.update', $role) }}">
        @csrf @method('PUT')
        <p class="text-muted">Pilih menu yang bisa diakses oleh role <strong>{{ $role->name }}</strong>:</p>
        <div class="row">
        @foreach ($menus as $m)
            <div class="col-md-4 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="menu_ids[]" value="{{ $m->id }}" id="menu-{{ $m->id }}"
                        {{ (in_array($m->id, $assignedIds)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="menu-{{ $m->id }}">{{ $m->title }}</label>
                </div>
            </div>
        @endforeach
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.menu-role.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
