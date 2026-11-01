<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        $details = DetailPenjualan::with('penjualan.pembeli', 'barang')->orderByDesc('id')->paginate(15);
        return view('admin.detail_penjualan.index', compact('details'));
    }

    public function create(Request $request)
    {
        $penjualans = Penjualan::with('pembeli')->orderByDesc('id')->get();
        $barangs = Barang::orderBy('nama_barang')->get();
        $selectedPenjualan = $request->get('penjualan_id');
        return view('admin.detail_penjualan.create', compact('penjualans', 'barangs', 'selectedPenjualan'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        DetailPenjualan::create($data);

        return redirect()->route('admin.penjualan.show', $data['penjualan_id'])->with('success', 'Detail penjualan berhasil ditambahkan.');
    }

    public function edit(DetailPenjualan $detailPenjualan)
    {
        $penjualans = Penjualan::with('pembeli')->orderByDesc('id')->get();
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('admin.detail_penjualan.edit', ['detail' => $detailPenjualan, 'penjualans' => $penjualans, 'barangs' => $barangs]);
    }

    public function update(Request $request, DetailPenjualan $detailPenjualan)
    {
        $data = $this->validateData($request);
        $detailPenjualan->update($data);

        return redirect()->route('admin.detail-penjualan.index')->with('success', 'Detail penjualan berhasil diperbarui.');
    }

    public function destroy(DetailPenjualan $detailPenjualan)
    {
        $detailPenjualan->delete();
        return redirect()->route('admin.detail-penjualan.index')->with('success', 'Detail penjualan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'penjualan_id' => ['required', 'exists:penjualan,id'],
            'barang_id' => ['required', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'margin' => ['nullable', 'numeric'],
        ]);
    }
}
