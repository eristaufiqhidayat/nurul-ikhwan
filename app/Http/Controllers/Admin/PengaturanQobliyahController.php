<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanQobliyah;
use Illuminate\Http\Request;

/**
 * Form pengaturan durasi hitung mundur popup sholat sunnah qobliyah di layar TV.
 * Satu halaman berisi lima baris (Subuh..Isya), disimpan sekaligus.
 */
class PengaturanQobliyahController extends Controller
{
    public function edit()
    {
        $pengaturan = PengaturanQobliyah::semua();

        return view('admin.pengaturan_qobliyah.edit', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (PengaturanQobliyah::WAKTU as $waktu) {
            $rules["menit.$waktu"] = ['required', 'numeric', 'min:1', 'max:60'];
            $rules["aktif.$waktu"] = ['nullable', 'boolean'];
        }
        $data = $request->validate($rules, [], $this->attributeNames());

        foreach (PengaturanQobliyah::semua() as $p) {
            $p->update([
                'menit' => round((float) $data['menit'][$p->waktu], 2),
                'aktif' => (bool) ($data['aktif'][$p->waktu] ?? false),
            ]);
        }

        return redirect()->route('admin.pengaturan-qobliyah.edit')
            ->with('success', 'Pengaturan hitung mundur qobliyah berhasil disimpan. Layar TV memakai nilai baru paling lambat 1 menit lagi, atau langsung setelah di-refresh.');
    }

    private function attributeNames(): array
    {
        $names = [];
        foreach (PengaturanQobliyah::WAKTU as $waktu) {
            $names["menit.$waktu"] = "menit $waktu";
        }

        return $names;
    }
}
