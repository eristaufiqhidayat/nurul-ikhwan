<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriKegiatan;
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
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'urutan' => ['nullable', 'integer'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['image'] = $this->storeImage($request);
        $data['aktif'] = $request->boolean('aktif', true);

        GaleriKegiatan::create($data);

        return redirect()->route('admin.galeri-kegiatan.index')->with('success', 'Foto kegiatan berhasil ditambahkan.');
    }

    public function edit(GaleriKegiatan $galeriKegiatan)
    {
        return view('admin.galeri_kegiatan.edit', ['item' => $galeriKegiatan]);
    }

    public function update(Request $request, GaleriKegiatan $galeriKegiatan)
    {
        $data = $request->validate([
            'caption' => ['required', 'string', 'max:255'],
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

        return redirect()->route('admin.galeri-kegiatan.index')->with('success', 'Foto kegiatan berhasil diperbarui.');
    }

    public function destroy(GaleriKegiatan $galeriKegiatan)
    {
        $this->deleteImage($galeriKegiatan->image);
        $galeriKegiatan->delete();

        return redirect()->route('admin.galeri-kegiatan.index')->with('success', 'Foto kegiatan berhasil dihapus.');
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
