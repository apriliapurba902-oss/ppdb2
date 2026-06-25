<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'judul',
        'isi',
        'kategori',     // info | warning | success | urgent
        'aktif',        // tampil / tidak di halaman siswa
        'dibaca_at',    // null = belum dibaca (opsional, bisa dikosongkan)
    ];

    protected $casts = [
        'aktif'     => 'boolean',
        'dibaca_at' => 'datetime',
    ];
}