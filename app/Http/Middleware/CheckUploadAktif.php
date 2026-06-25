<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Pengaturan;

class CheckUploadAktif
{
    public function handle($request, Closure $next)
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan?->upload_aktif) {
            return redirect('/')->with('error', 'Upload berkas sedang ditutup.');
        }

        return $next($request);
    }
}