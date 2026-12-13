<?php

namespace App\Http\Controllers;

use App\Models\GaleriKegiatan;
use App\Models\JadwalSholat;
use App\Models\PengaturanQobliyah;
use Illuminate\Support\Carbon;

class TvController extends Controller
{
    public function index()
    {
        [$prayers, $slides] = $this->loadData();
        $qobliyah = PengaturanQobliyah::detikPerWaktu();

        return view('tv', compact('prayers', 'slides', 'qobliyah'));
    }

    /**
     * Endpoint JSON ringan dipakai layar TV untuk sinkron data berkala tanpa
     * reload halaman penuh (lihat script di resources/views/tv.blade.php).
     * Kalau fetch ini gagal (mis. internet masjid putus), browser cukup
     * membiarkan data terakhir yang sudah berhasil diambil tetap tampil.
     */
    public function data()
    {
        [$prayers, $slides] = $this->loadData();

        return response()->json([
            'prayers' => $prayers,
            'slides' => $slides,
            'qobliyah' => PengaturanQobliyah::detikPerWaktu(),
        ]);
    }

    private function loadData(): array
    {
        $jadwal = JadwalSholat::where('tanggal', '<=', Carbon::today())
            ->orderByDesc('tanggal')
            ->first();

        $prayers = $jadwal ? [
            ['label' => 'Imsak', 'time' => $this->fmt($jadwal->imsak)],
            ['label' => 'Subuh', 'time' => $this->fmt($jadwal->subuh)],
            ['label' => 'Terbit', 'time' => $this->fmt($jadwal->terbit)],
            ['label' => 'Dzuhur', 'time' => $this->fmt($jadwal->dzuhur)],
            ['label' => 'Ashar', 'time' => $this->fmt($jadwal->ashar)],
            ['label' => 'Maghrib', 'time' => $this->fmt($jadwal->maghrib)],
            ['label' => 'Isya', 'time' => $this->fmt($jadwal->isya)],
        ] : null;

        $slides = GaleriKegiatan::where('aktif', true)
            ->orderBy('urutan')->orderByDesc('id')
            ->get()
            ->map(fn ($g) => [
                'caption' => $g->caption,
                'image' => asset('storage/galeri/' . $g->image),
            ])
            ->values();
        $slides = $slides->isEmpty() ? null : $slides;

        return [$prayers, $slides];
    }

    private function fmt($time): string
    {
        return Carbon::parse($time)->format('H:i');
    }
}
