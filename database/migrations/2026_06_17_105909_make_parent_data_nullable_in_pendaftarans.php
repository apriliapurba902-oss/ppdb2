<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            $table->string('nama_ayah')->nullable()->change();
            $table->string('nik_ayah')->nullable()->change();
            $table->year('tahun_lahir_ayah')->nullable()->change();
            $table->string('pendidikan_ayah')->nullable()->change();
            $table->string('pekerjaan_ayah')->nullable()->change();
            $table->string('penghasilan_ayah')->nullable()->change();

            $table->string('nama_ibu')->nullable()->change();
            $table->string('nik_ibu')->nullable()->change();
            $table->year('tahun_lahir_ibu')->nullable()->change();
            $table->string('pendidikan_ibu')->nullable()->change();
            $table->string('pekerjaan_ibu')->nullable()->change();
            $table->string('penghasilan_ibu')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            $table->string('nama_ayah')->nullable(false)->change();
            $table->string('nik_ayah')->nullable(false)->change();
            $table->year('tahun_lahir_ayah')->nullable(false)->change();
            $table->string('pendidikan_ayah')->nullable(false)->change();
            $table->string('pekerjaan_ayah')->nullable(false)->change();
            $table->string('penghasilan_ayah')->nullable(false)->change();

            $table->string('nama_ibu')->nullable(false)->change();
            $table->string('nik_ibu')->nullable(false)->change();
            $table->year('tahun_lahir_ibu')->nullable(false)->change();
            $table->string('pendidikan_ibu')->nullable(false)->change();
            $table->string('pekerjaan_ibu')->nullable(false)->change();
            $table->string('penghasilan_ibu')->nullable(false)->change();
        });
    }
};