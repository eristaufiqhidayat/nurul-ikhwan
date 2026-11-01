<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembeli;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pembeli')->orderByDesc('id')->paginate(15);
        return view('admin.penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pembelis = Pembeli::orderBy('nama')->get();
        return view('admin.penjualan.create', compact('pembelis'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $penjualan = Penjualan::create($data);

        return redirect()->route('admin.penjualan.show', $penjualan)->with('success', 'Penjualan berhasil dibuat.');
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('pembeli', 'details.barang');
        return view('admin.penjualan.show', compact('penjualan'));
    }

    public function edit(Penjualan $penjualan)
    {
        $pembelis = Pembeli::orderBy('nama')->get();
        return view('admin.penjualan.edit', compact('penjualan', 'pembelis'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $data = $this->validateData($request);
        $penjualan->update($data);

        return redirect()->route('admin.penjualan.index')->with('success', 'Penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return redirect()->route('admin.penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'pembeli_id' => ['required', 'exists:pembeli,id'],
            'tanggal' => ['required', 'date'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'margin_total' => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}
