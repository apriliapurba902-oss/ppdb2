<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        if (Pengaturan::count() === 0) {
            Pengaturan::create([
                'ppdb_aktif'   => true,
                'upload_aktif' => true,
            ]);
        }
    }
}