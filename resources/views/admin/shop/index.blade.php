@extends('admin.layout')
@section('title', 'Toko')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.shop.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Toko</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Nama Toko</th><th>Pemilik</th><th>Deskripsi</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($shops as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->user->name ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($s->description, 60) }}</td>
                    <td>
                        <a href="{{ route('admin.shop.edit', $s) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.shop.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus toko ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada toko.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $shops->links() }}
</div></div>
@endsection
