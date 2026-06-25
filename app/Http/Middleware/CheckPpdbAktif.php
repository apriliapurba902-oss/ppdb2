<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Pengaturan;

class CheckPpdbAktif
{
    public function handle($request, Closure $next)
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan?->ppdb_aktif) {
            return redirect('/')->with('error', 'Pendaftaran PPDB sedang ditutup.');
        }

        return $next($request);
    }
}