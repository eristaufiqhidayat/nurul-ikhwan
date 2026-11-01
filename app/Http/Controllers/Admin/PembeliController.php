<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index(Request $request)
    {
        $pembelis = Pembeli::when($request->q, fn ($q) => $q->where('nama', 'like', "%{$request->q}%"))
            ->orderBy('nama')->paginate(15)->withQueryString();
        return view('admin.pembeli.index', compact('pembelis'));
    }

    public function create()
    {
        return view('admin.pembeli.create');
    }

    public function store(Request $request)
    {
        Pembeli::create($this->validateData($request));
        return redirect()->route('admin.pembeli.index')->with('success', 'Pembeli berhasil ditambahkan.');
    }

    public function edit(Pembeli $pembeli)
    {
        return view('admin.pembeli.edit', compact('pembeli'));
    }

    public function update(Request $request, Pembeli $pembeli)
    {
        $pembeli->update($this->validateData($request));
        return redirect()->route('admin.pembeli.index')->with('success', 'Pembeli berhasil diperbarui.');
    }

    public function destroy(Pembeli $pembeli)
    {
        $pembeli->delete();
        return redirect()->route('admin.pembeli.index')->with('success', 'Pembeli berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
        ]);
    }
}
