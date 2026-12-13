<?php

namespace App\Http\Controllers;

use App\Models\GaleriKegiatan;
use App\Models\JadwalSholat;
use App\Models\PengaturanQobliyah;
use App\Models\PengaturanWaktuSholat;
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
        $prayers = $this->jadwalHariIni();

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

    /**
     * Jadwal sholat hari ini (tanggal menurut zona waktu lokasi masjid):
     *  1. kalau ada data manual di menu Jadwal Sholat untuk tanggal ini -> pakai itu
     *  2. selain itu dihitung otomatis dari koordinat di menu Lokasi & Waktu Sholat
     */
    private function jadwalHariIni(): ?array
    {
        $pengaturan = PengaturanWaktuSholat::aktifAman();
        $hariIni = $pengaturan->hariIni();

        $manual = JadwalSholat::whereDate('tanggal', $hariIni->toDateString())->first();
        if ($manual) {
            return [
                ['label' => 'Imsak', 'time' => $this->fmt($manual->imsak)],
                ['label' => 'Subuh', 'time' => $this->fmt($manual->subuh)],
                ['label' => 'Terbit', 'time' => $this->fmt($manual->terbit)],
                ['label' => 'Dzuhur', 'time' => $this->fmt($manual->dzuhur)],
                ['label' => 'Ashar', 'time' => $this->fmt($manual->ashar)],
                ['label' => 'Maghrib', 'time' => $this->fmt($manual->maghrib)],
                ['label' => 'Isya', 'time' => $this->fmt($manual->isya)],
            ];
        }

        try {
            $prayers = [];
            foreach ($pengaturan->hitung($hariIni) as $label => $time) {
                $prayers[] = ['label' => $label, 'time' => $time];
            }

            return $prayers;
        } catch (\Throwable $e) {
            report($e);

            return null; // layar TV memakai jadwal contoh bawaannya
        }
    }

    private function fmt($time): string
    {
        return Carbon::parse($time)->format('H:i');
    }
}
