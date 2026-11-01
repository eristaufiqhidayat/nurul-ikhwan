@extends('admin.layout')
@section('title', 'Pembeli')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama pembeli" value="{{ request('q') }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('admin.pembeli.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pembeli</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead><tr><th>Nama</th><th>Alamat</th><th>No. Telepon</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            @forelse ($pembelis as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->no_telepon }}</td>
                    <td>
                        <a href="{{ route('admin.pembeli.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.pembeli.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pembeli ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pembeli.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pembelis->links() }}
</div></div>
@endsection
