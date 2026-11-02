@extends('admin.layout')
@section('title', 'Galeri Kegiatan (Slideshow TV)')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Foto di sini ditampilkan bergantian di slideshow halaman TV (<code>/tv-nuris</code>), urut berdasarkan kolom "Urutan". Hanya yang "Aktif" yang ditampilkan. Setiap foto otomatis juga tampil sebagai berita Kegiatan/Kajian di homepage app.</p>
        <a href="{{ route('admin.galeri-kegiatan.create') }}" class="btn btn-primary btn-sm flex-shrink-0 ms-3"><i class="bi bi-plus-lg"></i> Tambah Foto</a>
    </div>
    <div class="row g-3">
        @forelse ($items as $it)
            <div class="col-md-3">
                <div class="card h-100">
                    <img src="{{ asset('storage/galeri/' . $it->image) }}" class="card-img-top" style="height:140px; object-fit:cover;" alt="{{ $it->caption }}">
                    <div class="card-body p-2">
                        <div class="small fw-semibold">{{ $it->caption }}</div>
                        <div class="small"><span class="badge bg-{{ $it->kategori === 'kajian' ? 'info text-dark' : 'secondary' }}">{{ ucfirst($it->kategori) }}</span></div>
                        <div class="small text-muted">Urutan: {{ $it->urutan }} &middot; {{ $it->aktif ? 'Aktif' : 'Nonaktif' }}</div>
                        <div class="mt-2 d-flex gap-1">
                            <a href="{{ route('admin.galeri-kegiatan.edit', $it) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.galeri-kegiatan.destroy', $it) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-4">Belum ada foto kegiatan.</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
</div></div>
@endsection
