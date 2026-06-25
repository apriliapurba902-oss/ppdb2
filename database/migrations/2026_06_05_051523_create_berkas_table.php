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
        Schema::create('berkas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pendaftaran_id');

            $table->string('kk');
            $table->string('akta');
            $table->string('foto');
            $table->string('ijazah_tk');

            $table->timestamps();

            // Relasi ke tabel pendaftaran
            $table->foreign('pendaftaran_id')
      ->references('id')
      ->on('pendaftarans')
      ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};