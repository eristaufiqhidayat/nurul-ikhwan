<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Durasi popup hitung mundur sholat sunnah qobliyah di layar TV, per waktu sholat.
 * Diisi awal 12.8 menit (12:48) untuk semua waktu = nilai yang sebelumnya
 * tertanam di tv.blade.php, supaya tampilan TV tidak berubah setelah migrate.
 */
class CreatePengaturanQobliyahsTable extends Migration
{
    public function up()
    {
        Schema::create('pengaturan_qobliyahs', function (Blueprint $table) {
            $table->id();
            $table->string('waktu', 20)->unique(); // Subuh, Dzuhur, Ashar, Maghrib, Isya
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->decimal('menit', 5, 2)->default(12.80);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        $now = Carbon::now();
        foreach (['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'] as $i => $waktu) {
            DB::table('pengaturan_qobliyahs')->insert([
                'waktu' => $waktu,
                'urutan' => $i + 1,
                'menit' => 12.80,
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('pengaturan_qobliyahs');
    }
}
