<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class AdminController extends Controller
{
    private const REF_DATE    = '2026-07-01';
    private const JARAK_BOBOT = 1000;

    // ======================================================
    // HELPER: Query dengan skor ranking
    // ======================================================
    private function queryDenganRanking()
    {
        return Pendaftaran::selectRaw("
            *,
            (
                CAST(IFNULL(jarak, 0) AS DECIMAL(10, 4)) * " . self::JARAK_BOBOT . "
                - TIMESTAMPDIFF(YEAR, tanggal_lahir, '" . self::REF_DATE . "')
            ) AS skor_ranking
        ")
        ->orderBy('skor_ranking', 'asc');
    }

    // ======================================================
    // Dashboard
    // ======================================================
    public function dashboard()
    {
        $pendaftaran = $this->queryDenganRanking()->with('berkas')->paginate(10);
        $total       = Pendaftaran::count();
        $verifikasi  = Pendaftaran::where('status', 'Diverifikasi')->count();
        $belum       = Pendaftaran::where('status', 'Menunggu')->count();
        $diterima    = Pendaftaran::where('status', 'Diterima')->count();
        $ditolak     = Pendaftaran::where('status', 'Ditolak')->count();

        return view('admin.dashboard', compact('pendaftaran', 'total', 'verifikasi', 'belum', 'diterima', 'ditolak'));
    }

    // ======================================================
    // Detail Pendaftar
    // ======================================================
    public function detail($id)
    {
        $pendaftaran = Pendaftaran::with('berkas')->findOrFail($id);

        return view('admin.detail', compact('pendaftaran'));
    }

    // ======================================================
    // Semua Data Pendaftar
    // ======================================================
    public function pendaftar()
    {
        $pendaftaran = $this->queryDenganRanking()->with('berkas')->paginate(10);
        $total       = Pendaftaran::count();
        $verifikasi  = Pendaftaran::where('status', 'Diverifikasi')->count();
        $belum       = Pendaftaran::where('status', 'Menunggu')->count();
        $diterima    = Pendaftaran::where('status', 'Diterima')->count();
        $ditolak     = Pendaftaran::where('status', 'Ditolak')->count();

        return view('admin.pendaftar', compact('pendaftaran', 'total', 'verifikasi', 'belum', 'diterima', 'ditolak'));
    }

    // ======================================================
    // Edit Pendaftar
    // ======================================================
    public function editPendaftar($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        return view('admin.edit-pendaftar', compact('pendaftaran'));
    }

    // ======================================================
    // Update Pendaftar
    // ======================================================
    public function updatePendaftar(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nik'           => 'nullable|string|max:20',
            'no_kk'         => 'nullable|string|max:50',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'agama'         => 'nullable|string|max:20',
            'anak_ke'       => 'nullable|integer|min:1',
            'no_hp'         => 'nullable|string|max:20',
            'alamat'        => 'nullable|string',
            'desa'          => 'nullable|string|max:100',
            'kecamatan'     => 'nullable|string|max:100',
            'kode_pos'      => 'nullable|string|max:20',
            'nama_ayah'     => 'nullable|string|max:255',
            'nama_ibu'      => 'nullable|string|max:255',
            'status'        => 'nullable|in:Menunggu,Diverifikasi,Diterima,Ditolak,Cadangan',
        ]);

        $pendaftaran->nama_lengkap  = $request->nama_lengkap;
        $pendaftaran->nik           = $request->nik;
        $pendaftaran->no_kk         = $request->no_kk;
        $pendaftaran->tempat_lahir  = $request->tempat_lahir;
        $pendaftaran->tanggal_lahir = $request->tanggal_lahir;
        $pendaftaran->jenis_kelamin = $request->jenis_kelamin;
        $pendaftaran->agama         = $request->agama;
        $pendaftaran->anak_ke       = $request->anak_ke;
        $pendaftaran->alamat        = $request->alamat;
        $pendaftaran->desa          = $request->desa;
        $pendaftaran->kecamatan     = $request->kecamatan;
        $pendaftaran->kode_pos      = $request->kode_pos;
        $pendaftaran->no_hp         = $request->no_hp;
        $pendaftaran->nama_ayah     = $request->nama_ayah;
        $pendaftaran->nama_ibu      = $request->nama_ibu;
        $pendaftaran->status        = $request->status;
        $pendaftaran->save();

        return redirect()->route('admin.pendaftar')
            ->with('success', "Data {$pendaftaran->nama_lengkap} berhasil diperbarui.");
    }

    // ======================================================
    // Hapus Pendaftar
    // ======================================================
    public function destroyPendaftar($id)
    {
        $pendaftaran = Pendaftaran::with('berkas')->findOrFail($id);
        $nama        = $pendaftaran->nama_lengkap;

        if ($pendaftaran->berkas) {
            foreach (['kk', 'akta', 'foto', 'ijazah_tk'] as $field) {
                if ($pendaftaran->berkas->$field) {
                    Storage::disk('public')->delete($pendaftaran->berkas->$field);
                }
            }
            $pendaftaran->berkas->delete();
        }

        $pendaftaran->delete();

        return redirect()->route('admin.pendaftar')
            ->with('success', "Data {$nama} berhasil dihapus.");
    }

    // ======================================================
    // Verifikasi Berkas
    // ======================================================
    public function verifikasi()
    {
        $pendaftaran  = $this->queryDenganRanking()->with('berkas')->get();
        $menunggu     = Pendaftaran::where('status', 'Menunggu')->count();
        $diverifikasi = Pendaftaran::where('status', 'Diverifikasi')->count();
        $diterima     = Pendaftaran::where('status', 'Diterima')->count();
        $cadangan     = Pendaftaran::where('status', 'Cadangan')->count();
        $ditolak      = Pendaftaran::where('status', 'Ditolak')->count();

        return view('admin.verifikasi', compact('pendaftaran', 'menunggu', 'diverifikasi', 'diterima', 'cadangan', 'ditolak'));
    }

    // ======================================================
    // Proses Verifikasi
    // ======================================================
    public function prosesVerifikasi(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:Menunggu,Diverifikasi,Diterima,Ditolak,Cadangan',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()
            ->with('success', "Status {$pendaftaran->nama_lengkap} berhasil diperbarui.");
    }

    // ======================================================
    // Update Status
    // ======================================================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:Menunggu,Diverifikasi,Diterima,Ditolak,Cadangan',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        $labelStatus = [
            'Menunggu'     => 'menunggu verifikasi',
            'Diverifikasi' => 'diverifikasi',
            'Diterima'     => 'diterima',
            'Ditolak'      => 'ditolak',
            'Cadangan'     => 'cadangan',
        ];

        return redirect()->back()
            ->with('success', "Status {$pendaftaran->nama_lengkap} berhasil diubah menjadi " . ($labelStatus[$request->status] ?? $request->status) . ".");
    }

    // ======================================================
    // Pengumuman Siswa
    // ======================================================
    public function pengumuman()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->with('berkas')->first();

        $pengumuman = class_exists(\App\Models\Pengumuman::class)
            ? \App\Models\Pengumuman::where('aktif', true)->latest()->get()
            : collect([]);

        return view('pengumuman', compact('pendaftaran', 'pengumuman'));
    }

    // ======================================================
    // Pengumuman Admin
    // ======================================================
    public function pengumumanAdmin()
    {
        $pendaftaran = $this->queryDenganRanking()->get();

        return view('admin.pengumuman', compact('pendaftaran'));
    }

    // ======================================================
    // Export Halaman
    // ======================================================
    public function export()
    {
        $pendaftaran = $this->queryDenganRanking()->with('berkas')->paginate(20);
        $total       = Pendaftaran::count();
        $verifikasi  = Pendaftaran::where('status', 'Diverifikasi')->count();
        $menunggu    = Pendaftaran::where('status', 'Menunggu')->count();
        $diterima    = Pendaftaran::where('status', 'Diterima')->count();
        $ditolak     = Pendaftaran::where('status', 'Ditolak')->count();

        return view('admin.export', compact('pendaftaran', 'total', 'verifikasi', 'menunggu', 'diterima', 'ditolak'));
    }

    // ======================================================
    // Export Download Excel
    // ======================================================
    public function exportDownload(Request $request)
    {
        $query = $this->queryDenganRanking();

        if ($request->filter_status && $request->filter_status !== 'semua') {
            $query->where('status', $request->filter_status);
        }

        $data        = $query->get();
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pendaftar PPDB');

        $sheet->mergeCells('A1:Y1');
        $sheet->setCellValue('A1', 'DATA PENDAFTAR PPDB SDN 177047 SILANGIT – TA 2026/2027');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7F0000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $kolom = [
            'No', 'Peringkat', 'Skor Ranking', 'Nama Lengkap', 'NIK', 'No. KK',
            'Tempat Lahir', 'Tanggal Lahir', 'Usia', 'Jenis Kelamin', 'Agama',
            'Alamat', 'Desa', 'Kecamatan', 'Kode Pos', 'Jarak (km)',
            'Nama Ayah', 'Pekerjaan Ayah', 'Penghasilan Ayah',
            'Nama Ibu', 'Pekerjaan Ibu', 'Penghasilan Ibu',
            'No. HP', 'Status', 'Tanggal Daftar',
        ];

        foreach ($kolom as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue("{$col}2", $label);
        }

        $lastCol = Coordinate::stringFromColumnIndex(count($kolom));
        $sheet->getStyle("A2:{$lastCol}2")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'B71C1C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(20);

        $refDate = Carbon::parse(self::REF_DATE);

        foreach ($data as $i => $item) {
            $r           = $i + 3;
            $usiaTahun   = (int) Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
            $skorRanking = isset($item->skor_ranking)
                ? round((float) $item->skor_ranking, 2)
                : (((float) ($item->jarak ?? 0)) * self::JARAK_BOBOT) - $usiaTahun;

            $values = [
                $i + 1, $i + 1, $skorRanking,
                $item->nama_lengkap, $item->nik, $item->no_kk,
                $item->tempat_lahir,
                $item->tanggal_lahir ? Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : '-',
                $usiaTahun . ' tahun',
                $item->jenis_kelamin, $item->agama, $item->alamat,
                $item->desa, $item->kecamatan, $item->kode_pos, $item->jarak,
                $item->nama_ayah, $item->pekerjaan_ayah, $item->penghasilan_ayah,
                $item->nama_ibu, $item->pekerjaan_ibu, $item->penghasilan_ibu,
                $item->no_hp, $item->status,
                $item->created_at->format('d/m/Y H:i'),
            ];

            foreach ($values as $idx => $val) {
                $col = Coordinate::stringFromColumnIndex($idx + 1);
                $sheet->setCellValue("{$col}{$r}", $val ?? '-');
            }

            if ($i % 2 === 0) {
                $sheet->getStyle("A{$r}:{$lastCol}{$r}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFEBEE']],
                ]);
            }

            $statusColor = match($item->status) {
                'Diterima'     => '2E7D32',
                'Ditolak'      => 'B71C1C',
                'Diverifikasi' => '1565C0',
                'Cadangan'     => '6A1B9A',
                default        => 'E65100',
            };
            $colStatus = Coordinate::stringFromColumnIndex(24);
            $sheet->getStyle("{$colStatus}{$r}")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => $statusColor]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $colSkor = Coordinate::stringFromColumnIndex(3);
            $sheet->getStyle("{$colSkor}{$r}")->getNumberFormat()->setFormatCode('0.00');
            $sheet->getStyle("{$colSkor}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $lastRow = count($data) + 2;
        $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
        ]);

        foreach (range(1, count($kolom)) as $idx) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($idx))->setAutoSize(true);
        }

        $sheet->freezePane('A3');

        $filename = 'Data_Pendaftar_PPDB_Ranking_' . now()->format('d-m-Y_His') . '.xlsx';

        if (ob_get_length()) ob_end_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    // ======================================================
    // Halaman Pengaturan
    // ======================================================
    public function pengaturan()
    {
        $pengaturan = Pengaturan::aktif();

        return view('admin.pengaturan', compact('pengaturan'));
    }

    // ======================================================
    // Simpan Pengaturan
    // ======================================================
    public function updatePengaturan(Request $request)
    {
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        $pengaturan->ppdb_aktif   = $request->boolean('ppdb_aktif');
        $pengaturan->upload_aktif = $request->boolean('upload_aktif');

        $pengaturan->save();

        // Kalau request AJAX (dari toggle auto-save), return JSON
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}