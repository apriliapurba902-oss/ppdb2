<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'no_kk',
        'tempat_lahir',
        'tanggal_lahir',
        'usia',
        'jenis_kelamin',
        'agama',
        'kewarganegaraan',
        'berkebutuhan_khusus',
        'anak_ke',
        'desa',
        'kecamatan',
        'kode_pos',
        'alamat',
        'jarak',

        'nama_ayah',
        'nik_ayah',
        'tahun_lahir_ayah',
        'pendidikan_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',

        'nama_ibu',
        'nik_ibu',
        'tahun_lahir_ibu',
        'pendidikan_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',

        'no_hp',
        'latitude',
        'longitude',
        'status',
        'keterangan', // ← ditambahkan untuk menyimpan alasan Ditolak / Cadangan
    ];

    // Relasi ke User (pemilik akun)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Berkas (dokumen yang diunggah)
    public function berkas()
    {
        return $this->hasOne(Berkas::class, 'pendaftaran_id');
    }
}