<?php

namespace App\Services;

use DateTimeInterface;

/**
 * Hitung waktu sholat dari koordinat lokasi (algoritma astronomi standar,
 * diadaptasi dari PrayTimes.org) dengan parameter metode Kemenag RI:
 *  - Subuh: matahari 20° di bawah ufuk, Isya: 18°
 *  - Ashar: panjang bayangan = 1x tinggi benda (Syafi'i)
 *  - Imsak: 10 menit sebelum Subuh
 *  - Ihtiyat (pengaman) beberapa menit ditambahkan ke tiap waktu (Terbit dikurangi)
 *
 * Semua parameter bisa diubah lewat array $opsi.
 */
class WaktuSholatCalculator
{
    public const DEFAULT_OPSI = [
        'sudut_subuh' => 20.0,
        'sudut_isya' => 18.0,
        'faktor_ashar' => 1,      // 1 = Syafi'i, 2 = Hanafi
        'imsak_menit' => 10,      // menit sebelum Subuh
        'ihtiyat_menit' => 2,
        'ketinggian' => 0,        // meter di atas permukaan laut
        'koreksi' => [],          // koreksi manual per waktu (menit), mis. ['Dzuhur' => 1]
    ];

    public const URUTAN = ['Imsak', 'Subuh', 'Suruk', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];

    private float $lat;
    private float $lng;
    private float $zona;
    private array $opsi;
    private float $jDate = 0;

    public function __construct(float $lat, float $lng, float $zonaWaktu = 7, array $opsi = [])
    {
        $this->lat = $lat;
        $this->lng = $lng;
        $this->zona = $zonaWaktu;
        $this->opsi = array_merge(self::DEFAULT_OPSI, $opsi);
    }

    /**
     * Waktu sholat untuk satu tanggal, format ['Imsak' => '04:01', ...].
     */
    public function untukTanggal(DateTimeInterface $tanggal): array
    {
        $this->jDate = $this->julian((int) $tanggal->format('Y'), (int) $tanggal->format('n'), (int) $tanggal->format('j'))
            - $this->lng / (15 * 24);

        $jam = $this->hitungJam();

        $ihtiyat = (float) $this->opsi['ihtiyat_menit'] / 60;
        $hasil = [
            'Subuh' => $jam['subuh'] + $ihtiyat,
            'Suruk' => $jam['terbit'] - $ihtiyat,
            'Dzuhur' => $jam['dzuhur'] + $ihtiyat,
            'Ashar' => $jam['ashar'] + $ihtiyat,
            'Maghrib' => $jam['maghrib'] + $ihtiyat,
            'Isya' => $jam['isya'] + $ihtiyat,
        ];
        $hasil['Imsak'] = $hasil['Subuh'] - (float) $this->opsi['imsak_menit'] / 60;

        $koreksi = (array) $this->opsi['koreksi'];
        $out = [];
        foreach (self::URUTAN as $nama) {
            $h = $hasil[$nama] + ((float) ($koreksi[$nama] ?? 0)) / 60;
            // Suruk (terbit) dibulatkan ke bawah, waktu lain ke atas (kebiasaan Kemenag: lebih aman)
            $out[$nama] = $this->formatJam($h, $nama === 'Suruk' ? 'bawah' : 'atas');
        }

        return $out;
    }

    // ------------------------------------------------------------------
    // Perhitungan astronomi
    // ------------------------------------------------------------------

    private function hitungJam(): array
    {
        // tebakan awal (jam lokal matahari), lalu diperhalus dua kali
        $t = ['subuh' => 5, 'terbit' => 6, 'dzuhur' => 12, 'ashar' => 13, 'maghrib' => 18, 'isya' => 18];

        for ($i = 0; $i < 2; $i++) {
            $p = array_map(fn ($v) => $v / 24, $t);
            $sunAngle = 0.833 + 0.0347 * sqrt(max(0, (float) $this->opsi['ketinggian']));
            $t = [
                'subuh' => $this->sunAngleTime((float) $this->opsi['sudut_subuh'], $p['subuh'], true),
                'terbit' => $this->sunAngleTime($sunAngle, $p['terbit'], true),
                'dzuhur' => $this->midDay($p['dzuhur']),
                'ashar' => $this->asrTime((float) $this->opsi['faktor_ashar'], $p['ashar']),
                'maghrib' => $this->sunAngleTime($sunAngle, $p['maghrib']),
                'isya' => $this->sunAngleTime((float) $this->opsi['sudut_isya'], $p['isya']),
            ];
        }

        // dari waktu matahari lokal ke zona waktu
        foreach ($t as $k => $v) {
            $t[$k] = $v + $this->zona - $this->lng / 15;
        }

        return $t;
    }

    private function sunPosition(float $jd): array
    {
        $d = $jd - 2451545.0;
        $g = $this->fixAngle(357.529 + 0.98560028 * $d);
        $q = $this->fixAngle(280.459 + 0.98564736 * $d);
        $l = $this->fixAngle($q + 1.915 * $this->dsin($g) + 0.020 * $this->dsin(2 * $g));
        $e = 23.439 - 0.00000036 * $d;

        $ra = $this->darctan2($this->dcos($e) * $this->dsin($l), $this->dcos($l)) / 15;
        $eqt = $q / 15 - $this->fixHour($ra);
        $decl = $this->darcsin($this->dsin($e) * $this->dsin($l));

        return ['decl' => $decl, 'eqt' => $eqt];
    }

    private function midDay(float $time): float
    {
        $eqt = $this->sunPosition($this->jDate + $time)['eqt'];

        return $this->fixHour(12 - $eqt);
    }

    private function sunAngleTime(float $angle, float $time, bool $sebelumTengahHari = false): float
    {
        $decl = $this->sunPosition($this->jDate + $time)['decl'];
        $noon = $this->midDay($time);
        $cos = (-$this->dsin($angle) - $this->dsin($decl) * $this->dsin($this->lat))
            / ($this->dcos($decl) * $this->dcos($this->lat));
        $t = $this->darccos(max(-1, min(1, $cos))) / 15;

        return $noon + ($sebelumTengahHari ? -$t : $t);
    }

    private function asrTime(float $faktor, float $time): float
    {
        $decl = $this->sunPosition($this->jDate + $time)['decl'];
        $angle = -$this->darccot($faktor + $this->dtan(abs($this->lat - $decl)));

        return $this->sunAngleTime($angle, $time);
    }

    private function julian(int $y, int $m, int $d): float
    {
        if ($m <= 2) {
            $y -= 1;
            $m += 12;
        }
        $a = floor($y / 100);
        $b = 2 - $a + floor($a / 4);

        return floor(365.25 * ($y + 4716)) + floor(30.6001 * ($m + 1)) + $d + $b - 1524.5;
    }

    private function formatJam(float $jam, string $bulat): string
    {
        $jam = $this->fixHour($jam);
        $menit = $jam * 60;
        // toleransi kecil supaya 12:00.0000001 tidak jadi 12:01
        $menit = $bulat === 'atas' ? ceil($menit - 1e-6) : floor($menit + 1e-6);
        $menit = (int) $menit % (24 * 60);

        return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }

    // ---- trigonometri dalam derajat ----
    private function dsin($d) { return sin(deg2rad($d)); }
    private function dcos($d) { return cos(deg2rad($d)); }
    private function dtan($d) { return tan(deg2rad($d)); }
    private function darcsin($x) { return rad2deg(asin($x)); }
    private function darccos($x) { return rad2deg(acos($x)); }
    private function darctan2($y, $x) { return rad2deg(atan2($y, $x)); }
    private function darccot($x) { return rad2deg(atan(1 / $x)); }
    private function fixAngle($a) { return $this->fix($a, 360); }
    private function fixHour($a) { return $this->fix($a, 24); }

    private function fix(float $a, float $b): float
    {
        $a = $a - $b * floor($a / $b);

        return $a < 0 ? $a + $b : $a;
    }
}
