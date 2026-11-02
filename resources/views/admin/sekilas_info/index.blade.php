@extends('admin.layout')
@section('title', 'Sekilas Info')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Banner ini tampil di bagian "Sekilas Info" pada homepage (<code>/</code>). Yang ditampilkan di homepage adalah entri paling baru (teratas di tabel ini).</p>
        <a href="{{ route('admin.sekilas-info.create') }}" class="btn btn-primary btn-sm flex-shrink-0 ms-3"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th style="width:90px">Foto</th><th>Judul</th><th>Deskripsi</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $it)
                <tr>
                    <td>
                        @if ($it->image_url)
                            <img src="{{ $it->image_url }}" style="width:70px; height:50px; object-fit:cover; border-radius:6px;">
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>{{ $it->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($it->description, 70) }}</td>
                    <td>
                        <a href="{{ route('admin.sekilas-info.edit', $it) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.sekilas-info.destroy', $it) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus info ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada Sekilas Info.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div></div>
@endsection
