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

        $version = self::versiHalaman();

        return response()
            ->view('tv', compact('prayers', 'slides', 'qobliyah', 'version'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Penanda versi kode layar TV. Berubah setiap kali tv.blade.php / controller ini
     * di-deploy ulang, supaya layar TV yang sudah terbuka berhari-hari tahu kalau
     * kodenya usang dan memuat ulang halamannya sendiri (lihat refreshData()).
     */
    private static function versiHalaman(): string
    {
        $files = [resource_path('views/tv.blade.php'), __FILE__];

        return substr(md5(implode('|', array_map(fn ($f) => @filemtime($f) . ':' . @filesize($f), $files))), 0, 12);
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

        // no-store: sebagian browser TV lama mengabaikan opsi fetch `cache: 'no-store'`
        // dan menyajikan JSON lama dari cache-nya sendiri -> jadwal tidak pernah berubah.
        return response()->json([
            'prayers' => $prayers,
            'slides' => $slides,
            'qobliyah' => PengaturanQobliyah::detikPerWaktu(),
            'version' => self::versiHalaman(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache')
          ->header('Expires', '0');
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
