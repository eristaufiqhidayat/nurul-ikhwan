<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangHarga;
use Illuminate\Http\Request;

class BarangHargaController extends Controller
{
    public function index()
    {
        $hargas = BarangHarga::with('barang')->orderByDesc('tanggal')->paginate(15);
        return view('admin.barang_harga.index', compact('hargas'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('admin.barang_harga.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        BarangHarga::create($data);

        return redirect()->route('admin.barang-harga.index')->with('success', 'Harga barang berhasil ditambahkan.');
    }

    public function edit(BarangHarga $barangHarga)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('admin.barang_harga.edit', ['harga' => $barangHarga, 'barangs' => $barangs]);
    }

    public function update(Request $request, BarangHarga $barangHarga)
    {
        $data = $this->validateData($request);
        $barangHarga->update($data);

        return redirect()->route('admin.barang-harga.index')->with('success', 'Harga barang berhasil diperbarui.');
    }

    public function destroy(BarangHarga $barangHarga)
    {
        $barangHarga->delete();
        return redirect()->route('admin.barang-harga.index')->with('success', 'Harga barang berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'barang_id' => ['required', 'exists:barang,id'],
            'tanggal' => ['required', 'date'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
