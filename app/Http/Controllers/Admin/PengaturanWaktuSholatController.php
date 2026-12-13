<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalSholat;
use App\Models\PengaturanWaktuSholat;
use Illuminate\Http\Request;

/**
 * Lokasi masjid & parameter hitung waktu sholat otomatis untuk layar TV.
 */
class PengaturanWaktuSholatController extends Controller
{
    public function edit()
    {
        $pengaturan = PengaturanWaktuSholat::aktif();

        // Pratinjau 7 hari ke depan; tanggal yang punya jadwal manual ditandai
        $mulai = $pengaturan->hariIni();
        $manual = JadwalSholat::whereBetween('tanggal', [$mulai->toDateString(), $mulai->copy()->addDays(6)->toDateString()])
            ->pluck('tanggal')
            ->map(fn ($t) => \Illuminate\Support\Carbon::parse($t)->toDateString())
            ->all();

        $pratinjau = [];
        for ($i = 0; $i < 7; $i++) {
            $tgl = $mulai->copy()->addDays($i);
            $pratinjau[] = [
                'tanggal' => $tgl,
                'waktu' => $pengaturan->hitung($tgl),
                'manual' => in_array($tgl->toDateString(), $manual, true),
            ];
        }

        return view('admin.pengaturan_waktu_sholat.edit', compact('pengaturan', 'pratinjau'));
    }

    public function update(Request $request)
    {
        $rules = [
            'nama_lokasi' => ['required', 'string', 'max:120'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'zona_waktu' => ['required', 'numeric', 'between:-12,14'],
            'sudut_subuh' => ['required', 'numeric', 'between:10,25'],
            'sudut_isya' => ['required', 'numeric', 'between:10,25'],
            'faktor_ashar' => ['required', 'in:1,2'],
            'imsak_menit' => ['required', 'integer', 'between:0,30'],
            'ihtiyat_menit' => ['required', 'integer', 'between:0,10'],
        ];
        foreach (array_keys(PengaturanWaktuSholat::WAKTU) as $w) {
            $rules['koreksi_' . $w] = ['required', 'integer', 'between:-30,30'];
        }

        $data = $request->validate($rules, [], [
            'nama_lokasi' => 'nama lokasi',
            'zona_waktu' => 'zona waktu',
            'sudut_subuh' => 'sudut Subuh',
            'sudut_isya' => 'sudut Isya',
            'faktor_ashar' => 'metode Ashar',
            'imsak_menit' => 'jarak Imsak',
            'ihtiyat_menit' => 'ihtiyat',
        ]);

        PengaturanWaktuSholat::aktif()->update($data);

        return redirect()->route('admin.pengaturan-waktu-sholat.edit')
            ->with('success', 'Pengaturan lokasi & waktu sholat disimpan. Layar TV memakai jadwal baru paling lambat 1 menit lagi.');
    }
}
