<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageInfo;
use Illuminate\Http\Request;

class PageInfoController extends Controller
{
    public function index()
    {
        $pageInfos = PageInfo::orderByDesc('id')->paginate(15);
        return view('admin.pageinfo.index', compact('pageInfos'));
    }

    public function create()
    {
        return view('admin.pageinfo.create');
    }

    public function store(Request $request)
    {
        PageInfo::create($this->validateData($request));
        return redirect()->route('admin.pageinfo.index')->with('success', 'Page info berhasil ditambahkan.');
    }

    public function edit(PageInfo $pageinfo)
    {
        return view('admin.pageinfo.edit', ['pageInfo' => $pageinfo]);
    }

    public function update(Request $request, PageInfo $pageinfo)
    {
        $pageinfo->update($this->validateData($request));
        return redirect()->route('admin.pageinfo.index')->with('success', 'Page info berhasil diperbarui.');
    }

    public function destroy(PageInfo $pageinfo)
    {
        $pageinfo->delete();
        return redirect()->route('admin.pageinfo.index')->with('success', 'Page info berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
