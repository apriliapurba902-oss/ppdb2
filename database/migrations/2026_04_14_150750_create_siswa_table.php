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
    Schema::create('siswa', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nisn')->unique();
        $table->date('tanggal_lahir');
        $table->text('alamat');
        $table->string('no_hp');
        $table->string('asal_sekolah')->nullable();

        // Dokumen
        $table->string('akta')->nullable();
        $table->string('kk')->nullable();
        $table->string('ktp_ortu')->nullable();
        $table->string('domisili')->nullable();
        $table->string('ijazah')->nullable();
        $table->string('foto')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
