<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'nisn',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'asal_sekolah',
        'akta',
        'kk',
        'ktp_ortu',
        'domisili',
        'ijazah',
        'foto'
    ];
}