<?php

namespace App\Models;

use App\Services\WaktuSholatCalculator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Lokasi masjid & parameter hitung waktu sholat otomatis (hanya satu baris).
 */
class PengaturanWaktuSholat extends Model
{
    public const WAKTU = ['imsak' => 'Imsak', 'subuh' => 'Subuh', 'terbit' => 'Terbit', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya'];

    public const BAWAAN = [
        'nama_lokasi' => 'Ciputat Timur, Tangerang Selatan',
        'latitude' => -6.3,
        'longitude' => 106.76,
        'zona_waktu' => 7,
        'sudut_subuh' => 20,
        'sudut_isya' => 18,
        'faktor_ashar' => 1,
        'imsak_menit' => 10,
        'ihtiyat_menit' => 2,
    ];

    protected $fillable = [
        'nama_lokasi', 'latitude', 'longitude', 'zona_waktu', 'sudut_subuh', 'sudut_isya',
        'faktor_ashar', 'imsak_menit', 'ihtiyat_menit',
        'koreksi_imsak', 'koreksi_subuh', 'koreksi_terbit', 'koreksi_dzuhur',
        'koreksi_ashar', 'koreksi_maghrib', 'koreksi_isya',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'zona_waktu' => 'float',
        'sudut_subuh' => 'float',
        'sudut_isya' => 'float',
        'faktor_ashar' => 'integer',
        'imsak_menit' => 'integer',
        'ihtiyat_menit' => 'integer',
    ];

    /** Satu-satunya baris pengaturan; dibuat dengan nilai bawaan kalau belum ada. */
    public static function aktif(): self
    {
        return self::query()->first() ?? self::create(self::BAWAAN);
    }

    /**
     * Seperti aktif(), tapi tidak pernah melempar error (mis. tabel belum
     * di-migrate di server): kembali ke nilai bawaan tanpa menyimpan.
     */
    public static function aktifAman(): self
    {
        try {
            return self::aktif();
        } catch (\Throwable $e) {
            report($e);

            return new self(self::BAWAAN);
        }
    }

    public function kalkulator(): WaktuSholatCalculator
    {
        $koreksi = [];
        foreach (self::WAKTU as $kolom => $label) {
            $koreksi[$label] = (int) $this->{'koreksi_' . $kolom};
        }

        return new WaktuSholatCalculator($this->latitude, $this->longitude, $this->zona_waktu, [
            'sudut_subuh' => $this->sudut_subuh,
            'sudut_isya' => $this->sudut_isya,
            'faktor_ashar' => $this->faktor_ashar,
            'imsak_menit' => $this->imsak_menit,
            'ihtiyat_menit' => $this->ihtiyat_menit,
            'koreksi' => $koreksi,
        ]);
    }

    /** Tanggal hari ini menurut zona waktu lokasi masjid (bukan zona server). */
    public function hariIni(): Carbon
    {
        return Carbon::now('UTC')->addMinutes((int) round($this->zona_waktu * 60))->startOfDay();
    }

    /** Waktu sholat hitungan untuk satu tanggal: ['Imsak' => '04:00', ...]. */
    public function hitung(Carbon $tanggal): array
    {
        return $this->kalkulator()->untukTanggal($tanggal);
    }
}
