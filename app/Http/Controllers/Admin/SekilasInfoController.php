<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageInfo;
use Illuminate\Http\Request;

class SekilasInfoController extends Controller
{
    /**
     * "Sekilas Info" adalah banner info/donasi yang tampil di homepage (/).
     * Datanya disimpan di tabel pageinfo dengan category = 'qurban', sama
     * seperti yang dibaca app Flutter lewat GET /api/pageinfo?category=qurban.
     */
    private const CATEGORY = 'qurban';

    public function index()
    {
        $items = PageInfo::where('category', self::CATEGORY)->orderByDesc('id')->paginate(20);
        return view('admin.sekilas_info.index', compact('items'));
    }

    public function create()
    {
        return view('admin.sekilas_info.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['category'] = self::CATEGORY;
        $data['image'] = $this->storeImage($request);

        PageInfo::create($data);

        return redirect()->route('admin.sekilas-info.index')->with('success', 'Sekilas Info berhasil ditambahkan.');
    }

    public function edit(PageInfo $sekilasInfo)
    {
        return view('admin.sekilas_info.edit', ['item' => $sekilasInfo]);
    }

    public function update(Request $request, PageInfo $sekilasInfo)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $sekilasInfo->update($data);

        return redirect()->route('admin.sekilas-info.index')->with('success', 'Sekilas Info berhasil diperbarui.');
    }

    public function destroy(PageInfo $sekilasInfo)
    {
        $sekilasInfo->delete();
        return redirect()->route('admin.sekilas-info.index')->with('success', 'Sekilas Info berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $dir = public_path('storage/uploads');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return $name;
    }
}
