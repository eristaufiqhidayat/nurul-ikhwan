<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('parent')->orderBy('order')->paginate(20);
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $parents = Menu::orderBy('title')->get();
        return view('admin.menu.create', compact('parents'));
    }

    public function store(Request $request)
    {
        Menu::create($this->validateData($request));
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $parents = Menu::where('id', '!=', $menu->id)->orderBy('title')->get();
        return view('admin.menu.edit', compact('menu', 'parents'));
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validateData($request, $menu->id));
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->roles()->detach();
        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null): array
    {
        $parentRules = ['nullable', 'exists:menus,id'];
        if ($ignoreId) {
            $parentRules[] = "not_in:{$ignoreId}";
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'route' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'parent_id' => $parentRules,
            'order' => ['nullable', 'integer'],
        ]);
    }
}
