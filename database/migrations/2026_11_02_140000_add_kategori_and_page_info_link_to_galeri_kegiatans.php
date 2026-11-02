<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKategoriAndPageInfoLinkToGaleriKegiatans extends Migration
{
    public function up()
    {
        Schema::table('galeri_kegiatans', function (Blueprint $table) {
            $table->string('kategori')->default('kegiatan')->after('caption'); // 'kegiatan' atau 'kajian'
            $table->unsignedBigInteger('page_info_id')->nullable()->after('kategori');
        });
    }

    public function down()
    {
        Schema::table('galeri_kegiatans', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'page_info_id']);
        });
    }
}
