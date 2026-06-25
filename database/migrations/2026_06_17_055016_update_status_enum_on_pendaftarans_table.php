<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah ENUM status agar include Cadangan
        \DB::statement("ALTER TABLE pendaftarans MODIFY COLUMN status ENUM('Menunggu','Diverifikasi','Diterima','Ditolak','Cadangan') NOT NULL DEFAULT 'Menunggu'");
    }

    public function down(): void
    {
        \DB::statement("ALTER TABLE pendaftarans MODIFY COLUMN status ENUM('Menunggu','Diverifikasi','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu'");
    }
};