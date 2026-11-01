<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangMasukInv;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $items = BarangMasuk::with('barang')->orderByDesc('id')->paginate(15);
        return view('admin.barang_masuk.index', compact('items'));
    }

    public function create(Request $request)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $invoices = BarangMasukInv::with('supplier')->orderByDesc('id')->get();
        $selectedInv = $request->get('id_inv');
        return view('admin.barang_masuk.create', compact('barangs', 'invoices', 'selectedInv'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        BarangMasuk::create($data);

        return redirect()->route('admin.barang-masuk-inv.show', $data['id_inv'])
            ->with('success', 'Item barang masuk berhasil ditambahkan.');
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $invoices = BarangMasukInv::with('supplier')->orderByDesc('id')->get();
        return view('admin.barang_masuk.edit', ['item' => $barangMasuk, 'barangs' => $barangs, 'invoices' => $invoices]);
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $data = $this->validateData($request);
        $barangMasuk->update($data);

        return redirect()->route('admin.barang-masuk.index')->with('success', 'Item barang masuk berhasil diperbarui.');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        $barangMasuk->delete();
        return redirect()->route('admin.barang-masuk.index')->with('success', 'Item barang masuk berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'id_inv' => ['required', 'exists:barang_masuk_invoice,id'],
            'barang_id' => ['required', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
