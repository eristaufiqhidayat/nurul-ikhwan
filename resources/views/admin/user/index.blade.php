@extends('admin.layout')
@section('title', 'User')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama/email" value="{{ request('q') }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah User</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge bg-secondary">{{ $u->role->name ?? '-' }}</span></td>
                    <td>
                        <a href="{{ route('admin.user.edit', $u) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.user.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada user.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div></div>
@endsection
