<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            // Tambah setelah tgl_pengumuman
            $table->date('tgl_batas_upload')->nullable()
                  ->after('tgl_tutup')
                  ->comment('Deadline upload berkas');
            $table->date('tgl_verifikasi_mulai')->nullable()
                  ->after('tgl_batas_upload')
                  ->comment('Mulai verifikasi berkas oleh panitia');
            $table->date('tgl_verifikasi_selesai')->nullable()
                  ->after('tgl_verifikasi_mulai')
                  ->comment('Selesai verifikasi berkas');
            $table->date('tgl_pengumuman_selesai')->nullable()
                  ->after('tgl_pengumuman')
                  ->comment('Tanggal selesai pengumuman hasil seleksi');
            $table->date('tgl_daftar_ulang')->nullable()
                  ->after('tgl_pengumuman_selesai')
                  ->comment('Tanggal daftar ulang siswa diterima');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_batas_upload',
                'tgl_verifikasi_mulai',
                'tgl_verifikasi_selesai',
                'tgl_pengumuman_selesai',
                'tgl_daftar_ulang',
            ]);
        });
    }
};