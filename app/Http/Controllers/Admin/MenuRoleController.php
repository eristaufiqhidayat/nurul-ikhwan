<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Role;
use Illuminate\Http\Request;

class MenuRoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('menus')->orderBy('name')->get();
        return view('admin.menu_role.index', compact('roles'));
    }

    public function edit(Role $role)
    {
        $menus = Menu::orderBy('order')->get();
        $assignedIds = $role->menus->pluck('id')->toArray();
        return view('admin.menu_role.edit', compact('role', 'menus', 'assignedIds'));
    }

    public function update(Request $request, Role $role)
    {
        $menuIds = $request->input('menu_ids', []);
        $role->menus()->sync($menuIds);

        return redirect()->route('admin.menu-role.index')->with('success', "Menu untuk role {$role->name} berhasil diperbarui.");
    }
}
