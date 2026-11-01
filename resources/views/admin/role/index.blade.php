@extends('admin.layout')
@section('title', 'Role')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.role.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Role</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Nama Role</th><th>Jumlah User</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($roles as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->users_count }}</td>
                    <td>
                        <a href="{{ route('admin.role.edit', $r) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.role.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus role ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada role.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $roles->links() }}
</div></div>
@endsection
