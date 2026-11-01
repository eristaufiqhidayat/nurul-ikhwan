<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->orderBy('name')->paginate(15);
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::orderBy('name')->get();
        return view('admin.category.create', compact('parents'));
    }

    public function store(Request $request)
    {
        Category::create($this->validateData($request));
        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $parents = Category::where('id', '!=', $category->id)->orderBy('name')->get();
        return view('admin.category.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validateData($request, $category->id));
        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null): array
    {
        $parentRules = ['nullable', 'exists:categories,id'];
        if ($ignoreId) {
            $parentRules[] = "not_in:{$ignoreId}";
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => $parentRules,
        ]);
    }
}
