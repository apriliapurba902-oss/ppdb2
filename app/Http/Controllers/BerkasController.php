<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;

class BerkasController extends Controller
{
    public function store(Request $request)
    {
        // Cek apakah upload berkas sedang aktif
        $pengaturan = Pengaturan::aktif();
        if (!$pengaturan->upload_aktif) {
            return redirect()->back()
                ->with('error', 'Upload berkas sedang ditutup oleh admin.');
        }

        $request->validate([
            'kk'        => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'akta'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'foto'      => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'ijazah_tk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Ambil pendaftaran milik user login
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->first();

        if (!$pendaftaran) {
            return redirect()
                ->route('form.pendaftaran')
                ->with('error', 'Anda belum mengisi form pendaftaran.');
        }

        // Simpan file
        $pathKk     = $request->file('kk')->store('berkas', 'public');
        $pathAkta   = $request->file('akta')->store('berkas', 'public');
        $pathFoto   = $request->file('foto')->store('berkas', 'public');
        $pathIjazah = $request->hasFile('ijazah_tk')
                        ? $request->file('ijazah_tk')->store('berkas', 'public')
                        : null;

        // Simpan atau update tabel berkas
        Berkas::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'kk'        => $pathKk,
                'akta'      => $pathAkta,
                'foto'      => $pathFoto,
                'ijazah_tk' => $pathIjazah,
            ]
        );

        return redirect()
            ->route('status.pendaftaran')
            ->with('success', 'Berkas berhasil diunggah! Pendaftaran sedang diproses panitia.');
    }
}