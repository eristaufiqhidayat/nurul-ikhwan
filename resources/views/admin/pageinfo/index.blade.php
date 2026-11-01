@extends('admin.layout')
@section('title', 'Page Info')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.pageinfo.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Page Info</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Deskripsi</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($pageInfos as $p)
                <tr>
                    <td>{{ $p->title }}</td>
                    <td>{{ $p->category }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($p->description, 60) }}</td>
                    <td>
                        <a href="{{ route('admin.pageinfo.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.pageinfo.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pageInfos->links() }}
</div></div>
@endsection
