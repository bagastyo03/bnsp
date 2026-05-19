<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'peserta'])->default('peserta')->after('email');
            $table->unsignedBigInteger('id_peserta')->nullable()->after('role');
            $table->foreign('id_peserta')->references('id_peserta')->on('pesertas')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_peserta']);
            $table->dropColumn(['role', 'id_peserta']);
        });
    }
};
