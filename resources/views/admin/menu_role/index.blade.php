@extends('admin.layout')
@section('title', 'Menu per Role')
@section('content')
<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Role</th><th>Jumlah Menu</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($roles as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->menus_count }}</td>
                    <td>
                        <a href="{{ route('admin.menu-role.edit', $r) }}" class="btn btn-sm btn-primary"><i class="bi bi-diagram-3"></i> Kelola Menu</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada role.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection
