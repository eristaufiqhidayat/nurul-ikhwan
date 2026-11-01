@extends('admin.layout')
@section('title', 'Menu')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Menu</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Judul</th><th>Route</th><th>Icon</th><th>Induk</th><th>Urutan</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($menus as $m)
                <tr>
                    <td>{{ $m->title }}</td>
                    <td><code>{{ $m->route }}</code></td>
                    <td>{{ $m->icon }}</td>
                    <td>{{ $m->parent->title ?? '-' }}</td>
                    <td>{{ $m->order }}</td>
                    <td>
                        <a href="{{ route('admin.menu.edit', $m) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.menu.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada menu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $menus->links() }}
</div></div>
@endsection
