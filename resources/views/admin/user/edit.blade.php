@extends('admin.layout')
@section('title', 'Edit User')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.user.update', $user) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password (biarkan kosong jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Role</label>
                <select name="role_id" class="form-select" required>
                    <option value="">-- pilih role --</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->id }}" {{ (old('role_id', $user->role_id) == $r->id) ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
