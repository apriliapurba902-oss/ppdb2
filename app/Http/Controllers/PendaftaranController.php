<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PendaftaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAHUN LAHIR YANG DIPERBOLEHKAN (syarat PPDB 2026/2027)
    |--------------------------------------------------------------------------
    | Calon siswa boleh daftar selama genap berusia 6 atau 7 tahun di SEPANJANG
    | tahun 2026 — bukan dihitung ketat per 1 Juli. Artinya:
    |   - lahir 2020 -> genap 6 tahun di tahun 2026
    |   - lahir 2019 -> genap 7 tahun di tahun 2026
    | Anak yang belum 6 tahun pas 1 Juli tapi lahir 2020 tetap boleh daftar.
    */
    const TAHUN_LAHIR_MIN = 2019;
    const TAHUN_LAHIR_MAX = 2020;

    /**
     * Validasi tahun lahir sesuai syarat usia PPDB.
     * Dipakai di store() & update() supaya aturannya tidak bisa dilewati
     * walau request dikirim langsung tanpa lewat form (mis. Postman/curl).
     */
    protected function validasiTahunLahir(string $tanggalLahir)
    {
        $tahun = Carbon::parse($tanggalLahir)->year;

        if ($tahun < self::TAHUN_LAHIR_MIN || $tahun > self::TAHUN_LAHIR_MAX) {
            return "Tanggal lahir tidak sesuai syarat PPDB. Calon siswa harus lahir tahun "
                . self::TAHUN_LAHIR_MIN . " atau " . self::TAHUN_LAHIR_MAX
                . " (genap usia 6 atau 7 tahun di tahun 2026).";
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // ── Cek apakah PPDB masih aktif ──
        $pengaturan = Pengaturan::first();

        if ($pengaturan && !$pengaturan->ppdb_aktif) {
            return back()->with('error', 'Pendaftaran PPDB sedang ditutup oleh admin.');
        }

        // ── Validasi lengkap ──
        $request->validate([
            'nama_lengkap'        => 'required|string|max:100',
            'nik'                 => 'required|digits:16',
            'no_kk'               => 'required|digits:16',
            'tempat_lahir'        => 'required|string|max:60',
            'tanggal_lahir'       => 'required|date',
            'jenis_kelamin'       => 'required|in:Laki-laki,Perempuan',
            'agama'               => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'kewarganegaraan'     => 'nullable|string|max:50',
            'berkebutuhan_khusus' => 'nullable|string|max:50',
            'anak_ke'             => 'required|integer|min:1|max:20',
            'desa'                => 'required|string|max:60',
            'kecamatan'           => 'required|string|max:60',
            'kode_pos'            => 'required|digits:5',
            'alamat'              => 'required|string|min:10|max:255',
            // GPS wajib karena penerimaan menggunakan sistem zonasi jarak ke sekolah.
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'jarak'               => 'required|string|max:50',
            'nama_ayah'           => 'required|string|max:100',
            'nik_ayah'            => 'nullable|digits:16',
            'tahun_lahir_ayah'    => 'nullable|integer|min:1950|max:' . (now()->year - 15),
            'pendidikan_ayah'     => 'nullable|in:Tidak Sekolah,SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ayah'      => 'nullable|string|max:60',
            'penghasilan_ayah'    => 'required|string|max:50',
            'nama_ibu'            => 'required|string|max:100',
            'nik_ibu'             => 'nullable|digits:16',
            'tahun_lahir_ibu'     => 'nullable|integer|min:1950|max:' . (now()->year - 15),
            'pendidikan_ibu'      => 'nullable|in:Tidak Sekolah,SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ibu'       => 'nullable|string|max:60',
            'penghasilan_ibu'     => 'required|string|max:50',
            'no_hp'               => 'required|regex:/^08[0-9]{8,11}$/',
            'usia'                => 'nullable|string|max:30',
        ]);

        // ── Validasi tahun lahir (syarat usia PPDB: lahir 2019 atau 2020) ──
        if ($pesanError = $this->validasiTahunLahir($request->tanggal_lahir)) {
            return back()->withInput()->with('error', $pesanError);
        }

        // ── Hitung usia dari tanggal_lahir (untuk ditampilkan/disimpan saja) ──
        $tanggalLahir = Carbon::parse($request->tanggal_lahir);
        $acuan        = Carbon::parse('2026-07-01');
        $usiaTahun    = $tanggalLahir->diffInYears($acuan);

        // ── Cek kuota ──
        if ($pengaturan && $pengaturan->kuota) {
            $sudahDiterima = Pendaftaran::where('status', 'Diterima')->count();
            if ($sudahDiterima >= $pengaturan->kuota) {
                return back()->with('error', 'Kuota pendaftaran sudah penuh.');
            }
        }

        // ── Cek apakah user sudah pernah daftar ──
        $sudahDaftar = Pendaftaran::where('user_id', auth()->id())->exists();
        if ($sudahDaftar) {
            return back()->with('error', 'Anda sudah pernah mendaftar.');
        }

        // ── Simpan data ──
        Pendaftaran::create([
            'user_id'               => auth()->id(),
            'nama_lengkap'          => $request->nama_lengkap,
            'nik'                   => $request->nik,
            'no_kk'                 => $request->no_kk,
            'tempat_lahir'          => $request->tempat_lahir,
            'tanggal_lahir'         => $request->tanggal_lahir,
            'usia'                  => $usiaTahun,
            'jenis_kelamin'         => $request->jenis_kelamin,
            'agama'                 => $request->agama,
            'kewarganegaraan'       => $request->kewarganegaraan ?? 'Indonesia',
            'berkebutuhan_khusus'   => $request->berkebutuhan_khusus ?? 'Tidak',
            'anak_ke'               => $request->anak_ke,
            'desa'                  => $request->desa,
            'kecamatan'             => $request->kecamatan,
            'kode_pos'              => $request->kode_pos,
            'alamat'                => $request->alamat,
            'jarak'                 => $request->jarak,
            'nama_ayah'             => $request->nama_ayah,
            'nik_ayah'              => $request->nik_ayah ?: null,
            'tahun_lahir_ayah'      => $request->tahun_lahir_ayah ?: null,
            'pendidikan_ayah'       => $request->pendidikan_ayah ?: null,
            'pekerjaan_ayah'        => $request->pekerjaan_ayah,
            'penghasilan_ayah'      => $request->penghasilan_ayah,
            'nama_ibu'              => $request->nama_ibu,
            'nik_ibu'               => $request->nik_ibu ?: null,
            'tahun_lahir_ibu'       => $request->tahun_lahir_ibu ?: null,
            'pendidikan_ibu'        => $request->pendidikan_ibu ?: null,
            'pekerjaan_ibu'         => $request->pekerjaan_ibu,
            'penghasilan_ibu'       => $request->penghasilan_ibu,
            'no_hp'                 => $request->no_hp,
            'latitude'              => $request->latitude,
            'longitude'             => $request->longitude,
            'status'                => 'Menunggu',
        ]);

        return redirect()
            ->route('upload.berkas')
            ->with('success', 'Data pendaftaran berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('form-pendaftaran', compact('pendaftaran'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $request->validate([
            'nama_lengkap'        => 'required|string|max:100',
            'nik'                 => 'required|digits:16',
            'no_kk'               => 'required|digits:16',
            'tempat_lahir'        => 'required|string|max:60',
            'tanggal_lahir'       => 'required|date',
            'jenis_kelamin'       => 'required|in:Laki-laki,Perempuan',
            'agama'               => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'kewarganegaraan'     => 'nullable|string|max:50',
            'berkebutuhan_khusus' => 'nullable|string|max:50',
            'anak_ke'             => 'required|integer|min:1|max:20',
            'desa'                => 'required|string|max:60',
            'kecamatan'           => 'required|string|max:60',
            'kode_pos'            => 'required|digits:5',
            'alamat'              => 'required|string|min:10|max:255',
            // GPS wajib karena penerimaan menggunakan sistem zonasi jarak ke sekolah.
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'jarak'               => 'required|string|max:50',
            'nama_ayah'           => 'required|string|max:100',
            'nik_ayah'            => 'nullable|digits:16',
            'tahun_lahir_ayah'    => 'nullable|integer|min:1950|max:' . (now()->year - 15),
            'pendidikan_ayah'     => 'nullable|in:Tidak Sekolah,SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ayah'      => 'nullable|string|max:60',
            'penghasilan_ayah'    => 'required|string|max:50',
            'nama_ibu'            => 'required|string|max:100',
            'nik_ibu'             => 'nullable|digits:16',
            'tahun_lahir_ibu'     => 'nullable|integer|min:1950|max:' . (now()->year - 15),
            'pendidikan_ibu'      => 'nullable|in:Tidak Sekolah,SD,SMP,SMA,D3,S1,S2,S3',
            'pekerjaan_ibu'       => 'nullable|string|max:60',
            'penghasilan_ibu'     => 'required|string|max:50',
            'no_hp'               => 'required|regex:/^08[0-9]{8,11}$/',
            'usia'                => 'nullable|string|max:30',
        ]);

        // ── Validasi tahun lahir (syarat usia PPDB: lahir 2019 atau 2020) ──
        if ($pesanError = $this->validasiTahunLahir($request->tanggal_lahir)) {
            return back()->withInput()->with('error', $pesanError);
        }

        $tanggalLahir = Carbon::parse($request->tanggal_lahir);
        $acuan        = Carbon::parse('2026-07-01');
        $usiaTahun    = $tanggalLahir->diffInYears($acuan);

        $pendaftaran->update([
            'nama_lengkap'          => $request->nama_lengkap,
            'nik'                   => $request->nik,
            'no_kk'                 => $request->no_kk,
            'tempat_lahir'          => $request->tempat_lahir,
            'tanggal_lahir'         => $request->tanggal_lahir,
            'usia'                  => $usiaTahun,
            'jenis_kelamin'         => $request->jenis_kelamin,
            'agama'                 => $request->agama,
            'kewarganegaraan'       => $request->kewarganegaraan ?? 'Indonesia',
            'berkebutuhan_khusus'   => $request->berkebutuhan_khusus ?? 'Tidak',
            'anak_ke'               => $request->anak_ke,
            'desa'                  => $request->desa,
            'kecamatan'             => $request->kecamatan,
            'kode_pos'              => $request->kode_pos,
            'alamat'                => $request->alamat,
            'jarak'                 => $request->jarak,
            'nama_ayah'             => $request->nama_ayah,
            'nik_ayah'              => $request->nik_ayah ?: null,
            'tahun_lahir_ayah'      => $request->tahun_lahir_ayah ?: null,
            'pendidikan_ayah'       => $request->pendidikan_ayah ?: null,
            'pekerjaan_ayah'        => $request->pekerjaan_ayah,
            'penghasilan_ayah'      => $request->penghasilan_ayah,
            'nama_ibu'              => $request->nama_ibu,
            'nik_ibu'               => $request->nik_ibu ?: null,
            'tahun_lahir_ibu'       => $request->tahun_lahir_ibu ?: null,
            'pendidikan_ibu'        => $request->pendidikan_ibu ?: null,
            'pekerjaan_ibu'         => $request->pekerjaan_ibu,
            'penghasilan_ibu'       => $request->penghasilan_ibu,
            'no_hp'                 => $request->no_hp,
            'latitude'              => $request->latitude,
            'longitude'             => $request->longitude,
        ]);

        return redirect()
            ->route('upload.berkas')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function status()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
            ->with('berkas')
            ->first();

        return view('status-pendaftaran', compact('pendaftaran'));
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK BUKTI PENDAFTARAN (semua status)
    |--------------------------------------------------------------------------
    */

    public function cetak($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pengaturan  = Pengaturan::first();

        // Hanya pemilik atau admin yang boleh cetak
        if (auth()->id() !== $pendaftaran->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('cetak-pendaftaran', compact('pendaftaran', 'pengaturan'));
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK BUKTI PENERIMAAN (khusus status Diterima)
    |--------------------------------------------------------------------------
    */

    public function cetakDiterima($id)
    {
        $pendaftaran = Pendaftaran::with('berkas')->findOrFail($id);

        // Hanya pemilik atau admin yang boleh akses
        if (auth()->id() !== $pendaftaran->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Hanya yang berstatus Diterima
        if ($pendaftaran->status !== 'Diterima') {
            abort(403, 'Pendaftaran belum berstatus Diterima.');
        }

        return view('cetak-diterima', compact('pendaftaran'));
    }
}