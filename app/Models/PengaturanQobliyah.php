<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Durasi hitung mundur popup sholat sunnah qobliyah di layar TV, satu baris per waktu sholat.
 */
class PengaturanQobliyah extends Model
{
    public const WAKTU = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
    public const DEFAULT_MENIT = 12.8;

    protected $fillable = ['waktu', 'urutan', 'menit', 'aktif'];

    protected $casts = [
        'menit' => 'float',
        'aktif' => 'boolean',
    ];

    /**
     * Semua baris pengaturan, urut Subuh..Isya. Baris yang belum ada dibuat
     * dengan nilai bawaan supaya form dan layar TV selalu lengkap.
     */
    public static function semua()
    {
        foreach (self::WAKTU as $i => $waktu) {
            self::firstOrCreate(
                ['waktu' => $waktu],
                ['urutan' => $i + 1, 'menit' => self::DEFAULT_MENIT, 'aktif' => true]
            );
        }

        return self::orderBy('urutan')->get();
    }

    /**
     * Durasi dalam detik per waktu sholat untuk layar TV, mis. ['Subuh' => 768, ...].
     * Waktu yang dinonaktifkan bernilai 0 (popup tidak muncul).
     */
    public static function detikPerWaktu(): array
    {
        $bawaan = array_fill_keys(self::WAKTU, (int) round(self::DEFAULT_MENIT * 60));

        try {
            $hasil = [];
            foreach (self::semua() as $p) {
                $hasil[$p->waktu] = $p->aktif ? (int) round($p->menit * 60) : 0;
            }

            return $hasil + $bawaan;
        } catch (\Throwable $e) {
            // Tabel belum ada (migrate belum dijalankan di server): layar TV tetap
            // jalan dengan durasi bawaan, bukan error 500.
            report($e);

            return $bawaan;
        }
    }
}
