<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriKegiatan;
use App\Models\PageInfo;
use Illuminate\Http\Request;

class GaleriKegiatanController extends Controller
{
    public function index()
    {
        $items = GaleriKegiatan::orderBy('urutan')->orderByDesc('id')->paginate(20);
        return view('admin.galeri_kegiatan.index', compact('items'));
    }

    public function create()
    {
        return view('admin.galeri_kegiatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'caption' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:kegiatan,kajian'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'urutan' => ['nullable', 'integer'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['image'] = $this->storeImage($request);
        $data['aktif'] = $request->boolean('aktif', true);

        $galeri = GaleriKegiatan::create($data);
        $this->syncPageInfo($galeri);

        return redirect()->route('admin.galeri-kegiatan.index')
            ->with('success', 'Foto kegiatan berhasil ditambahkan, dan otomatis tampil sebagai berita ' . $galeri->kategori . ' di homepage.');
    }

    public function edit(GaleriKegiatan $galeriKegiatan)
    {
        return view('admin.galeri_kegiatan.edit', ['item' => $galeriKegiatan]);
    }

    public function update(Request $request, GaleriKegiatan $galeriKegiatan)
    {
        $data = $request->validate([
            'caption' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:kegiatan,kajian'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'urutan' => ['nullable', 'integer'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($galeriKegiatan->image);
            $data['image'] = $this->storeImage($request);
        }
        $data['aktif'] = $request->boolean('aktif', true);

        $galeriKegiatan->update($data);
        $this->syncPageInfo($galeriKegiatan->fresh());

        return redirect()->route('admin.galeri-kegiatan.index')->with('success', 'Foto kegiatan berhasil diperbarui.');
    }

    public function destroy(GaleriKegiatan $galeriKegiatan)
    {
        if ($galeriKegiatan->page_info_id) {
            PageInfo::where('id', $galeriKegiatan->page_info_id)->delete();
        }
        $this->deleteImage($galeriKegiatan->image);
        $galeriKegiatan->delete();

        return redirect()->route('admin.galeri-kegiatan.index')->with('success', 'Foto kegiatan berhasil dihapus.');
    }

    /**
     * Buat/update record PageInfo (category=kegiatan|kajian) supaya foto yang
     * diupload di Galeri Kegiatan (untuk layar TV) otomatis ikut tampil sebagai
     * berita Kegiatan/Kajian di homepage app (GET /api/pageinfo?category=...).
     */
    private function syncPageInfo(GaleriKegiatan $galeri): void
    {
        $payload = [
            'title' => $galeri->caption,
            'description' => $galeri->caption,
            'image' => asset('storage/galeri/' . $galeri->image),
            'category' => $galeri->kategori,
        ];

        if ($galeri->page_info_id && PageInfo::where('id', $galeri->page_info_id)->exists()) {
            PageInfo::where('id', $galeri->page_info_id)->update($payload);
            return;
        }

        $pageInfo = PageInfo::create($payload);
        $galeri->update(['page_info_id' => $pageInfo->id]);
    }

    private function storeImage(Request $request): string
    {
        $dir = public_path('storage/galeri');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return $name;
    }

    private function deleteImage(?string $filename): void
    {
        if (!$filename) {
            return;
        }
        $path = public_path('storage/galeri/' . $filename);
        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
