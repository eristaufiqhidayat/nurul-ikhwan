<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeuanganMasjidsTable extends Migration
{
    public function up()
    {
        Schema::create('keuangan_masjids', function (Blueprint $table) {
            $table->id();
            $table->date('periode')->unique()->comment('Tanggal awal periode laporan, misal tanggal 1 setiap bulan');
            $table->decimal('infaq_jumat', 14, 2)->default(0);
            $table->decimal('donasi_lain', 14, 2)->default(0);
            $table->decimal('pengeluaran', 14, 2)->default(0);
            $table->decimal('saldo_akhir', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('keuangan_masjids');
    }
}
