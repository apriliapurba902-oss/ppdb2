<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::aktif();

        return view('admin.pengaturan', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        $pengaturan->ppdb_aktif   = $request->boolean('ppdb_aktif');
        $pengaturan->upload_aktif = $request->boolean('upload_aktif');

        $pengaturan->save();

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}