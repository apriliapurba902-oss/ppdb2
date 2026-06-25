<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExportController extends Controller
{
    public function exportExcel()
    {
        // ── 1. Ambil semua data ──────────────────────────
        $data = Pendaftaran::orderBy('created_at', 'desc')->get();

        // ── 1b. URUTKAN BERDASARKAN SKOR SELEKSI ─────────
        // Disamakan persis dengan logika di halaman Data Pendaftar,
        // Verifikasi, dan Pengumuman:
        //   Bobot  : Usia 60% + Jarak 40%
        //   Syarat : Usia minimal 6 tahun per 1 Juli 2026
        $data = $this->urutkanBerdasarkanSkor($data);

        // ── 2. Buat spreadsheet ──────────────────────────
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pendaftar');

        // ── 3. HEADER KOLOM ──────────────────────────────
        $headers = [
            'A' => 'Rank',
            'B' => 'Nama Lengkap',
            'C' => 'NIK',
            'D' => 'Tempat Lahir',
            'E' => 'Tanggal Lahir',
            'F' => 'Usia (per 1 Jul 2026)',
            'G' => 'Jenis Kelamin',
            'H' => 'Alamat',
            'I' => 'Jarak ke Sekolah (KM)',
            'J' => 'No. HP Orang Tua',
            'K' => 'Status',
            'L' => 'Tanggal Daftar',
        ];

        foreach ($headers as $col => $label) {
            $sheet->setCellValue("{$col}1", $label);
        }

        // Style header — background merah, teks putih, bold
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'B71C1C'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // ── 4. ISI DATA ───────────────────────────────────
        foreach ($data as $i => $row) {
            $r = $i + 2; // baris mulai dari 2

            $memenuhiUsia = $row->usia_hitung >= 6;

            // Kolom Rank: pendaftar yang tidak memenuhi syarat usia ditandai "—"
            // (tetap ada di bawah daftar, tapi tidak diberi nomor peringkat resmi)
            $rankValue = $memenuhiUsia ? ($i + 1) : '-';

            $sheet->setCellValue("A{$r}", $rankValue);
            $sheet->setCellValue("B{$r}", $row->nama_lengkap);
            $sheet->setCellValue("C{$r}", $row->nik);
            $sheet->setCellValue("D{$r}", $row->tempat_lahir);
            $sheet->setCellValue("E{$r}", \Carbon\Carbon::parse($row->tanggal_lahir)->format('d/m/Y'));
            $sheet->setCellValue("F{$r}", $row->usia_hitung . ' thn' . (!$memenuhiUsia ? ' (belum cukup usia)' : ''));
            $sheet->setCellValue("G{$r}", $row->jenis_kelamin);
            $sheet->setCellValue("H{$r}", $row->alamat ?? '-');
            $sheet->setCellValue("I{$r}", $row->jarak_num !== null ? number_format($row->jarak_num, 2) : '-');
            $sheet->setCellValue("J{$r}", $row->no_hp ?? '-');
            $sheet->setCellValue("K{$r}", $row->status);
            $sheet->setCellValue("L{$r}", \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i'));

            // Warna selang-seling baris (atau highlight kuning pucat jika belum cukup usia)
            if (!$memenuhiUsia) {
                $sheet->getStyle("A{$r}:L{$r}")->applyFromArray([
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFF8E1'],
                    ],
                ]);
            } elseif ($i % 2 === 0) {
                $sheet->getStyle("A{$r}:L{$r}")->applyFromArray([
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFEBEE'],
                    ],
                ]);
            }

            // Warna teks kolom Status sesuai nilai
            $statusColor = match($row->status) {
                'Diterima'     => '2E7D32', // hijau
                'Ditolak'      => 'B71C1C', // merah
                'Diverifikasi' => '1565C0', // biru
                'Cadangan'     => '0369A1', // biru muda
                default        => 'E65100', // oranye (menunggu)
            };
            $sheet->getStyle("K{$r}")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => $statusColor]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            // Kolom Rank rata tengah, beri warna khusus untuk 3 besar
            $rankFill = match(true) {
                !$memenuhiUsia    => null,
                $i === 0          => 'FEF9E7', // gold
                $i === 1          => 'F5F5F8', // silver
                $i === 2          => 'FEF3EC', // bronze
                default           => null,
            };
            $rankStyle = [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'font'      => ['bold' => true],
            ];
            if ($rankFill) {
                $rankStyle['fill'] = [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $rankFill],
                ];
            }
            $sheet->getStyle("A{$r}")->applyFromArray($rankStyle);

            // Kolom Usia & Jarak rata tengah
            $sheet->getStyle("F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("I{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // ── 5. BORDER semua sel ───────────────────────────
        $lastRow = count($data) + 1;
        $sheet->getStyle("A1:L{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'DDDDDD'],
                ],
            ],
        ]);

        // ── 6. AUTO SIZE semua kolom ──────────────────────
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // ── 7. FREEZE baris header ────────────────────────
        $sheet->freezePane('A2');

        // ── 8. DOWNLOAD ───────────────────────────────────
        $filename = 'Data_Pendaftar_PPDB_' . now()->format('d-m-Y_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Urutkan collection pendaftar berdasarkan skor tertimbang:
     *   Usia 60% + Jarak 40%
     * Syarat: usia minimal 6 tahun per 1 Juli 2026 (lahir <= 1 Juli 2020).
     *
     * Logika ini disamakan persis dengan blade Data Pendaftar, Verifikasi,
     * dan Pengumuman, supaya urutan di file Excel konsisten dengan tampilan
     * di web manapun urutan tersebut ditampilkan.
     */
    private function urutkanBerdasarkanSkor($pendaftaran)
    {
        $refDate    = \Carbon\Carbon::parse('2026-07-01');
        $bobotUsia  = 0.60;
        $bobotJarak = 0.40;

        $parseJarak = function ($val) {
            if ($val === null || $val === '') return null;
            if (is_numeric($val)) return (float) $val;
            if (preg_match('/-?\d+(?:[.,]\d+)?/', (string) $val, $m)) {
                return (float) str_replace(',', '.', $m[0]);
            }
            return null;
        };

        // Step 1 — Hitung usia & parse jarak untuk semua data
        $semua = $pendaftaran->map(function ($item) use ($refDate, $parseJarak) {
            $item->usia_hitung = (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
            $item->jarak_num   = $parseJarak($item->jarak ?? null);
            return $item;
        });

        // Step 2 — Pisahkan lolos & tidak lolos syarat usia
        $lolos      = $semua->filter(fn($item) => $item->usia_hitung >= 6)->values();
        $tidakLolos = $semua->filter(fn($item) => $item->usia_hitung < 6)->values();

        // Step 3 — Hitung min/max untuk normalisasi (hanya dari yang lolos)
        $usiaMin   = $lolos->min('usia_hitung')  ?? 0;
        $usiaMax   = $lolos->max('usia_hitung')  ?? 0;
        $jarakMin  = $lolos->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
        $jarakMax  = $lolos->whereNotNull('jarak_num')->max('jarak_num') ?? 0;

        $rentangUsia  = ($usiaMax  - $usiaMin)  > 0 ? ($usiaMax  - $usiaMin)  : 1;
        $rentangJarak = ($jarakMax - $jarakMin) > 0 ? ($jarakMax - $jarakMin) : 1;

        // Step 4 — Hitung skor tertimbang untuk yang lolos, urutkan descending
        $lolos = $lolos->map(function ($item) use (
            $usiaMin, $rentangUsia,
            $jarakMin, $rentangJarak,
            $bobotUsia, $bobotJarak
        ) {
            $skorUsia  = ($item->usia_hitung - $usiaMin) / $rentangUsia;
            $skorJarak = $item->jarak_num !== null
                ? 1 - (($item->jarak_num - $jarakMin) / $rentangJarak)
                : 0;

            $item->skor_total = ($skorUsia * $bobotUsia) + ($skorJarak * $bobotJarak);
            return $item;
        })->sortByDesc('skor_total')->values();

        // Step 5 — Untuk yang tidak lolos: urut jarak saja, ditaruh di bawah
        $tidakLolos = $tidakLolos->map(function ($item) {
            $item->skor_total = 0;
            return $item;
        })->sortBy(fn($item) => $item->jarak_num ?? PHP_FLOAT_MAX)->values();

        // Gabungkan: lolos dulu (urut skor), tidak lolos di bawah
        return $lolos->concat($tidakLolos)->values();
    }
}