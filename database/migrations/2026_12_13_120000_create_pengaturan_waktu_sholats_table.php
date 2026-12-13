<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Lokasi masjid & parameter hitung waktu sholat otomatis (satu baris).
 * Diisi awal: Ciputat Timur, Tangerang Selatan, metode Kemenag RI.
 */
class CreatePengaturanWaktuSholatsTable extends Migration
{
    public function up()
    {
        Schema::create('pengaturan_waktu_sholats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi', 120);
            $table->decimal('latitude', 9, 6);
            $table->decimal('longitude', 9, 6);
            $table->decimal('zona_waktu', 4, 2)->default(7); // WIB = 7
            $table->decimal('sudut_subuh', 4, 2)->default(20);
            $table->decimal('sudut_isya', 4, 2)->default(18);
            $table->unsignedTinyInteger('faktor_ashar')->default(1); // 1 Syafi'i, 2 Hanafi
            $table->unsignedTinyInteger('imsak_menit')->default(10);
            $table->unsignedTinyInteger('ihtiyat_menit')->default(2);
            foreach (['imsak', 'subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $w) {
                $table->smallInteger('koreksi_' . $w)->default(0);
            }
            $table->timestamps();
        });

        DB::table('pengaturan_waktu_sholats')->insert([
            'nama_lokasi' => 'Ciputat Timur, Tangerang Selatan',
            'latitude' => -6.300000,
            'longitude' => 106.760000,
            'zona_waktu' => 7,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('pengaturan_waktu_sholats');
    }
}
