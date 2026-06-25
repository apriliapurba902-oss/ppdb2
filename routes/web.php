<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Pendaftaran;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerkasController;

/*
|--------------------------------------------------------------------------
| SERVE FILE STORAGE (pengganti symlink)
|--------------------------------------------------------------------------
*/

Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
    $path = $folder . '/' . $filename;

    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }

    $file = Storage::disk('public')->get($path);
    $mime = Storage::disk('public')->mimeType($path);

    return response($file, 200)
        ->header('Content-Type', $mime)
        ->header('Cache-Control', 'public, max-age=86400');
})->where(['folder' => '[a-zA-Z0-9_\-]+', 'filename' => '.+']);

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD (user/siswa)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (auth()->user()->role == 'admin') {
        return redirect('/admin');
    }

    $pendaftaran = Pendaftaran::where('user_id', auth()->id())->with('berkas')->first();

    return view('dashboard', compact('pendaftaran'));

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | PROFILE
    |----------------------------------------------------------------------
    */

    Route::get('/profile',    [ProfileController::class, 'edit'])   ->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update']) ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | FORM PENDAFTARAN
    | Sudah daftar  → form-locked.blade.php
    | Belum daftar  → form-pendaftaran.blade.php
    |----------------------------------------------------------------------
    */

    Route::get('/form-pendaftaran', function () {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();

        if ($pendaftaran) {
            return view('form-locked', compact('pendaftaran'));
        }

        return view('form-pendaftaran', ['pendaftaran' => null]);

    })->name('form.pendaftaran')->middleware('ppdb.aktif');

    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store')->middleware('ppdb.aktif');

    Route::put('/pendaftaran/{id}', [PendaftaranController::class, 'update'])
        ->name('pendaftaran.update')->middleware('ppdb.aktif');

    /*
    |----------------------------------------------------------------------
    | UPLOAD BERKAS
    | Belum daftar      → redirect ke form pendaftaran
    | Sudah upload      → upload-berkas-locked.blade.php
    | Belum upload      → upload_berkas.blade.php
    |----------------------------------------------------------------------
    */

    Route::get('/upload-berkas', function () {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
            ->with('berkas')
            ->first();

        // Belum isi form pendaftaran → arahkan ke form dulu
        if (!$pendaftaran) {
            return redirect()->route('form.pendaftaran')
                ->with('error', 'Silakan isi form pendaftaran terlebih dahulu.');
        }

        // Sudah pernah upload berkas → tampilkan halaman terkunci
        if ($pendaftaran->berkas) {
            return view('upload-berkas-locked', compact('pendaftaran'));
        }

        // Belum upload → tampilkan form upload
        return view('upload_berkas', compact('pendaftaran'));

    })->name('upload.berkas')->middleware('upload.aktif');

    Route::post('/upload-berkas', [BerkasController::class, 'store'])
        ->name('berkas.store')->middleware('upload.aktif');

    /*
    |----------------------------------------------------------------------
    | STATUS PENDAFTARAN
    |----------------------------------------------------------------------
    */

    Route::get('/status-pendaftaran', [PendaftaranController::class, 'status'])
        ->name('status.pendaftaran');

    /*
    |----------------------------------------------------------------------
    | CETAK BUKTI PENDAFTARAN (semua status)
    |----------------------------------------------------------------------
    */

    Route::get('/cetak/{id}', [PendaftaranController::class, 'cetak'])
        ->name('cetak.pendaftaran');

    /*
    |----------------------------------------------------------------------
    | CETAK BUKTI PENERIMAAN (khusus status Diterima)
    |----------------------------------------------------------------------
    */

    Route::get('/cetak-diterima/{id}', [PendaftaranController::class, 'cetakDiterima'])
        ->name('cetak.diterima');

    /*
    |----------------------------------------------------------------------
    | PENGUMUMAN SISWA
    |----------------------------------------------------------------------
    */

    Route::get('/pengumuman', [AdminController::class, 'pengumuman'])
        ->name('pengumuman');

    /*
    |======================================================================
    | ADMIN ROUTES
    |======================================================================
    */

    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['auth'])
        ->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/pendaftar', [AdminController::class, 'pendaftar'])
            ->name('pendaftar');

        Route::get('/pendaftaran/{id}', [AdminController::class, 'detail'])
            ->name('detail');

        Route::get('/pendaftar/{id}/edit', [AdminController::class, 'editPendaftar'])
            ->name('pendaftar.edit');

        Route::put('/pendaftaran/{id}/update', [AdminController::class, 'updatePendaftar'])
            ->name('pendaftar.update');

        Route::delete('/pendaftaran/{id}/delete', [AdminController::class, 'destroyPendaftar'])
            ->name('pendaftar.delete');

        Route::put('/pendaftaran/{id}/status', [AdminController::class, 'updateStatus'])
            ->name('update-status');

        Route::get('/verifikasi', [AdminController::class, 'verifikasi'])
            ->name('verifikasi');

        Route::patch('/verifikasi/{id}', [AdminController::class, 'prosesVerifikasi'])
            ->name('verifikasi.proses');

        Route::get('/pengumuman', [AdminController::class, 'pengumumanAdmin'])
            ->name('pengumuman');

        Route::get('/export', [AdminController::class, 'export'])
            ->name('export');

        Route::get('/export/download', [AdminController::class, 'exportDownload'])
            ->name('export.download');

        Route::get('/pengaturan', [AdminController::class, 'pengaturan'])
            ->name('pengaturan');

        Route::post('/pengaturan', [AdminController::class, 'updatePengaturan'])
            ->name('pengaturan.update');

    });

});

require __DIR__.'/auth.php';