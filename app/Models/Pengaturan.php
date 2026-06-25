<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = [
        'ppdb_aktif',
        'upload_aktif',
    ];

    protected $casts = [
        'ppdb_aktif'   => 'boolean',
        'upload_aktif' => 'boolean',
    ];

    /**
     * Ambil pengaturan aktif (selalu baris pertama).
     * Jika belum ada, kembalikan instance kosong dengan nilai default.
     */
    public static function aktif(): self
    {
        return static::first() ?? new static([
            'ppdb_aktif'   => true,
            'upload_aktif' => true,
        ]);
    }
}