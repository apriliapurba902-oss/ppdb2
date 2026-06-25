<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            // ── 1. Mode pengisi ───────────────────────────────────────────────
            // 'orang_tua' = diisi ayah & ibu | 'wali' = diisi wali saja
            $table->enum('mode_pengisi', ['orang_tua', 'wali'])
                  ->default('orang_tua')
                  ->after('anak_ke');

            // ── 2. Kolom data wali (semua nullable) ───────────────────────────
            $table->string('nama_wali',        100)->nullable()->after('mode_pengisi');
            $table->string('nik_wali',          16)->nullable()->after('nama_wali');
            $table->string('hubungan_wali',     60)->nullable()->after('nik_wali');
            $table->unsignedSmallInteger('tahun_lahir_wali')->nullable()->after('hubungan_wali');
            $table->string('pendidikan_wali',   20)->nullable()->after('tahun_lahir_wali');
            $table->string('pekerjaan_wali',    60)->nullable()->after('pendidikan_wali');
            $table->string('penghasilan_wali',  40)->nullable()->after('pekerjaan_wali');

            // ── 3. Kolom ortu & no_hp → nullable ─────────────────────────────
            // Wajib diubah nullable karena kalau mode = wali, kolom ini tidak diisi
            $table->string('nama_ayah',        100)->nullable()->change();
            $table->string('penghasilan_ayah',  40)->nullable()->change();
            $table->string('nama_ibu',         100)->nullable()->change();
            $table->string('penghasilan_ibu',   40)->nullable()->change();
            $table->string('no_hp',             13)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            $table->dropColumn([
                'mode_pengisi',
                'nama_wali',
                'nik_wali',
                'hubungan_wali',
                'tahun_lahir_wali',
                'pendidikan_wali',
                'pekerjaan_wali',
                'penghasilan_wali',
            ]);

            $table->string('nama_ayah',        100)->nullable(false)->change();
            $table->string('penghasilan_ayah',  40)->nullable(false)->change();
            $table->string('nama_ibu',         100)->nullable(false)->change();
            $table->string('penghasilan_ibu',   40)->nullable(false)->change();
            $table->string('no_hp',             13)->nullable(false)->change();
        });
    }
};