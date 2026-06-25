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

            $table->id();

$table->foreignId('user_id');

$table->string('nama_lengkap');

$table->string('jenis_kelamin');

$table->string('nik');

$table->string('no_kk');

$table->string('tempat_lahir');

$table->date('tanggal_lahir');

$table->string('usia');

$table->string('agama');

$table->string('kewarganegaraan');

$table->string('berkebutuhan_khusus')->nullable();

$table->text('alamat');

$table->string('desa');

$table->string('kecamatan');

$table->string('kode_pos');

$table->integer('anak_ke');

$table->string('nama_ayah');

$table->string('nik_ayah');

$table->year('tahun_lahir_ayah');

$table->string('pendidikan_ayah');

$table->string('pekerjaan_ayah');

$table->string('penghasilan_ayah');

$table->string('nama_ibu');

$table->string('nik_ibu');

$table->year('tahun_lahir_ibu');

$table->string('pendidikan_ibu');

$table->string('pekerjaan_ibu');

$table->string('penghasilan_ibu');

$table->string('no_hp');

$table->double('latitude')->nullable();

$table->double('longitude')->nullable();

$table->string('jarak')->nullable();



$table->enum('status', [
    'Menunggu',
    'Diverifikasi',
    'Diterima',
    'Ditolak'
])->default('Menunggu');

$table->timestamps();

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