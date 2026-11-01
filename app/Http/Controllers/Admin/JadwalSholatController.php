<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalSholat;
use Illuminate\Http\Request;

class JadwalSholatController extends Controller
{
    public function index()
    {
        $jadwals = JadwalSholat::orderByDesc('tanggal')->paginate(20);
        return view('admin.jadwal_sholat.index', compact('jadwals'));
    }

    public function create()
    {
        return view('admin.jadwal_sholat.create');
    }

    public function store(Request $request)
    {
        JadwalSholat::create($this->validateData($request));
        return redirect()->route('admin.jadwal-sholat.index')->with('success', 'Jadwal sholat berhasil ditambahkan.');
    }

    public function edit(JadwalSholat $jadwalSholat)
    {
        return view('admin.jadwal_sholat.edit', ['jadwal' => $jadwalSholat]);
    }

    public function update(Request $request, JadwalSholat $jadwalSholat)
    {
        $jadwalSholat->update($this->validateData($request, $jadwalSholat->id));
        return redirect()->route('admin.jadwal-sholat.index')->with('success', 'Jadwal sholat berhasil diperbarui.');
    }

    public function destroy(JadwalSholat $jadwalSholat)
    {
        $jadwalSholat->delete();
        return redirect()->route('admin.jadwal-sholat.index')->with('success', 'Jadwal sholat berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date', 'unique:jadwal_sholats,tanggal' . ($ignoreId ? ",{$ignoreId}" : '')],
            'imsak' => ['required'],
            'subuh' => ['required'],
            'terbit' => ['required'],
            'dzuhur' => ['required'],
            'ashar' => ['required'],
            'maghrib' => ['required'],
            'isya' => ['required'],
        ]);
    }
}
