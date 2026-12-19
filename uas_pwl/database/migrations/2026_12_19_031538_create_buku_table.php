<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->char('kd_buku', 5)->primary();
            $table->string('judul_buku', 200);
            $table->year('tahun_terbit');
            $table->char('kd_kategori', 5);
            $table->timestamps();

            $table->foreign('kd_kategori')
                ->references('kd_kategori')
                ->on('kategori');
        });
    }

    public function down()
    {
        Schema::dropIfExists('buku');
    }
};
