<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeuanganMasjid;
use Illuminate\Http\Request;

class KeuanganMasjidController extends Controller
{
    public function index()
    {
        $laporans = KeuanganMasjid::orderByDesc('periode')->paginate(20);
        return view('admin.keuangan_masjid.index', compact('laporans'));
    }

    public function create()
    {
        return view('admin.keuangan_masjid.create');
    }

    public function store(Request $request)
    {
        KeuanganMasjid::create($this->validateData($request));
        return redirect()->route('admin.keuangan-masjid.index')->with('success', 'Laporan keuangan berhasil ditambahkan.');
    }

    public function edit(KeuanganMasjid $keuanganMasjid)
    {
        return view('admin.keuangan_masjid.edit', ['laporan' => $keuanganMasjid]);
    }

    public function update(Request $request, KeuanganMasjid $keuanganMasjid)
    {
        $keuanganMasjid->update($this->validateData($request, $keuanganMasjid->id));
        return redirect()->route('admin.keuangan-masjid.index')->with('success', 'Laporan keuangan berhasil diperbarui.');
    }

    public function destroy(KeuanganMasjid $keuanganMasjid)
    {
        $keuanganMasjid->delete();
        return redirect()->route('admin.keuangan-masjid.index')->with('success', 'Laporan keuangan berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'periode' => ['required', 'date', 'unique:keuangan_masjids,periode' . ($ignoreId ? ",{$ignoreId}" : '')],
            'infaq_jumat' => ['required', 'numeric', 'min:0'],
            'donasi_lain' => ['required', 'numeric', 'min:0'],
            'pengeluaran' => ['required', 'numeric', 'min:0'],
            'saldo_akhir' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
