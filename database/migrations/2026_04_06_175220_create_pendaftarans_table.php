<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id('id_daftar');
            $table->unsignedBigInteger('id_peserta');
            $table->string('kd_jurusan');
            $table->date('tgl_daftar');
            $table->enum('status', ['Aktif', 'Selesai', 'Batal'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_peserta')->references('id_peserta')->on('pesertas')->onDelete('cascade');
            $table->foreign('kd_jurusan')->references('kd_jurusan')->on('jurusans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
