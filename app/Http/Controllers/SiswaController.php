<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function create()
    {
        return view('daftar');
    }

    public function store(Request $request)
    {
        // VALIDASI UMUR
        $umur = \Carbon\Carbon::parse($request->tanggal_lahir)->age;

        if ($umur < 6) {
            return back()->with('error', 'Umur minimal 6 tahun');
        }

        // UPLOAD FILE
        $akta = $request->file('akta')?->store('dokumen');
        $kk = $request->file('kk')?->store('dokumen');
        $ktp = $request->file('ktp_ortu')?->store('dokumen');
        $domisili = $request->file('domisili')?->store('dokumen');
        $ijazah = $request->file('ijazah')?->store('dokumen');
        $foto = $request->file('foto')?->store('dokumen');

        // SIMPAN KE DATABASE
        Siswa::create([
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'asal_sekolah' => $request->asal_sekolah,
            'akta' => $akta,
            'kk' => $kk,
            'ktp_ortu' => $ktp,
            'domisili' => $domisili,
            'ijazah' => $ijazah,
            'foto' => $foto,
        ]);

        return "Pendaftaran berhasil!";
    }
}
