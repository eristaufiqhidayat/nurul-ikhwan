<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalSholatsTable extends Migration
{
    public function up()
    {
        Schema::create('jadwal_sholats', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->time('imsak');
            $table->time('subuh');
            $table->time('terbit');
            $table->time('dzuhur');
            $table->time('ashar');
            $table->time('maghrib');
            $table->time('isya');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwal_sholats');
    }
}
