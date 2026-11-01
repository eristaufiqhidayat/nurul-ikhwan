<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangMasukInv;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangMasukInvController extends Controller
{
    public function index()
    {
        $invoices = BarangMasukInv::with('supplier', 'barangMasuk')->orderByDesc('id')->paginate(15);
        return view('admin.barang_masuk_inv.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        return view('admin.barang_masuk_inv.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $invoice = BarangMasukInv::create($data);

        return redirect()->route('admin.barang-masuk-inv.show', $invoice)->with('success', 'Invoice barang masuk berhasil dibuat.');
    }

    public function show(BarangMasukInv $barangMasukInv)
    {
        $barangMasukInv->load('supplier', 'barangMasuk.barang');
        return view('admin.barang_masuk_inv.show', ['invoice' => $barangMasukInv]);
    }

    public function edit(BarangMasukInv $barangMasukInv)
    {
        $suppliers = Supplier::orderBy('nama')->get();
        return view('admin.barang_masuk_inv.edit', ['invoice' => $barangMasukInv, 'suppliers' => $suppliers]);
    }

    public function update(Request $request, BarangMasukInv $barangMasukInv)
    {
        $data = $this->validateData($request);
        $barangMasukInv->update($data);

        return redirect()->route('admin.barang-masuk-inv.index')->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(BarangMasukInv $barangMasukInv)
    {
        $barangMasukInv->delete();
        return redirect()->route('admin.barang-masuk-inv.index')->with('success', 'Invoice berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'id_supplier' => ['required', 'exists:supplier,id'],
            'tanggal' => ['required', 'date'],
        ]);
    }
}
