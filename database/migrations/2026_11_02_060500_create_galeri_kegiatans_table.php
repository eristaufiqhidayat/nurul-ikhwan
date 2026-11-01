<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGaleriKegiatansTable extends Migration
{
    public function up()
    {
        Schema::create('galeri_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('caption');
            $table->string('image');
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('galeri_kegiatans');
    }
}
