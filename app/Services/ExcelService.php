<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Models\SiswaModel;
use App\Models\KeteranganModel;

class ExcelService
{
    protected $siswaModel;
    protected $keteranganModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->keteranganModel = new KeteranganModel();
    }

    /**
     * Import data siswa DAN keterangan dari Excel
     * Format: nama | nis | tanggal_lahir | status | keterangan_1 | keterangan_2 | keterangan_3 | ...
     */
    public function importSiswa($file)
    {
        try {
            // Validasi file
            if (!$file->isValid()) {
                return [
                    'success' => false,
                    'message' => 'File tidak valid'
                ];
            }

            // Move file ke temporary folder
            $filePath = $file->getTempName();

            // Load Excel file
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Skip header row (row 1)
            array_shift($rows);

            $imported = 0;
            $skipped = 0;
            $keterangan_imported = 0;

            foreach ($rows as $row) {
                // Skip empty rows
                if (empty($row[0]) && empty($row[1]) && empty($row[2])) {
                    continue;
                }

                // Mapping kolom:
                // [0] = nama
                // [1] = nis
                // [2] = tanggal_lahir (DD/MM/YYYY)
                // [3] = status
                // [4] = keterangan_1
                // [5] = keterangan_2
                // [6] = keterangan_3
                // [7] = keterangan_4 (optional)
                // [8] = keterangan_5 (optional)
                
                $nama = trim($row[0] ?? '');
                $nis = trim($row[1] ?? '');
                $tanggal_lahir_raw = $row[2] ?? ''; // Raw value dari Excel
                $status = trim(strtolower($row[3] ?? 'tidak_lulus'));

                // Log raw value untuk debugging
                if (!empty($tanggal_lahir_raw)) {
                    log_message('info', "Raw Excel date for NIS {$nis}: {$tanggal_lahir_raw} (type: " . gettype($tanggal_lahir_raw) . ")");
                }

                // Validasi data siswa
                if (empty($nama) || empty($nis) || empty($tanggal_lahir_raw)) {
                    $skipped++;
                    continue;
                }

                // Validasi status
                if (!in_array($status, ['lulus', 'tidak_lulus', 'bersyarat'])) {
                    $status = 'tidak_lulus';
                }

                // Convert tanggal_lahir ke format YYYY-MM-DD
                $tanggal_lahir = $this->convertDateFormat($tanggal_lahir_raw);
                if (!$tanggal_lahir) {
                    log_message('error', "Failed to convert date for NIS {$nis}: {$tanggal_lahir_raw}");
                    $skipped++;
                    continue;
                }
                
                log_message('info', "Converted date for NIS {$nis}: {$tanggal_lahir_raw} -> {$tanggal_lahir}");

                // Check NIS duplikat
                if ($this->siswaModel->isNisExists($nis)) {
                    $skipped++;
                    continue;
                }

                // Prepare data siswa
                $data = [
                    'nama' => $nama,
                    'nis' => $nis,
                    'tanggal_lahir' => $tanggal_lahir,
                    'status' => $status,
                    'password' => $tanggal_lahir // Password = tanggal_lahir
                ];

                // Insert siswa
                $siswa_id = $this->siswaModel->insert($data);
                
                if ($siswa_id) {
                    $imported++;
                    
                    // IMPORT KETERANGAN dari kolom terpisah
                    // Mulai dari kolom index 4 (keterangan_1) sampai akhir
                    for ($i = 4; $i < count($row); $i++) {
                        $isi_keterangan = trim($row[$i] ?? '');
                        
                        // Skip jika kosong
                        if (empty($isi_keterangan)) {
                            continue;
                        }
                        
                        $keterangan_data = [
                            'siswa_id' => $siswa_id,
                            'isi_keterangan' => $isi_keterangan
                        ];
                        
                        if ($this->keteranganModel->insert($keterangan_data)) {
                            $keterangan_imported++;
                        }
                    }
                } else {
                    $skipped++;
                }
            }

            return [
                'success' => true,
                'imported' => $imported,
                'skipped' => $skipped,
                'keterangan_imported' => $keterangan_imported,
                'message' => 'Import berhasil'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'imported' => 0,
                'skipped' => 0,
                'keterangan_imported' => 0
            ];
        }
    }

    /**
     * Download template Excel dengan kolom keterangan terpisah
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header dengan kolom keterangan terpisah
        $sheet->setCellValue('A1', 'nama');
        $sheet->setCellValue('B1', 'nis');
        $sheet->setCellValue('C1', 'tanggal_lahir');
        $sheet->setCellValue('D1', 'status');
        $sheet->setCellValue('E1', 'keterangan_1');
        $sheet->setCellValue('F1', 'keterangan_2');
        $sheet->setCellValue('G1', 'keterangan_3');

        // Style header
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);

        // Set column width
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(50);
        $sheet->getColumnDimension('F')->setWidth(50);
        $sheet->getColumnDimension('G')->setWidth(50);

        // Add sample data DENGAN FORMAT TANGGAL DD/MM/YYYY
        $sheet->setCellValue('A2', 'Ahmad Rizki');
        $sheet->setCellValue('B2', '2021001');
        $sheet->setCellValue('C2', '15/06/2005');
        $sheet->setCellValue('D2', 'lulus');
        $sheet->setCellValue('E2', 'Selamat! Anda dinyatakan LULUS dengan nilai memuaskan.');
        $sheet->setCellValue('F2', 'Silakan melengkapi administrasi di ruang TU mulai tanggal 1 Juli 2024.');
        $sheet->setCellValue('G2', 'Pengambilan ijazah dapat dilakukan mulai tanggal 15 Juli 2024.');

        $sheet->setCellValue('A3', 'Siti Nurhaliza');
        $sheet->setCellValue('B3', '2021002');
        $sheet->setCellValue('C3', '20/08/2005');
        $sheet->setCellValue('D3', 'tidak_lulus');
        $sheet->setCellValue('E3', 'Maaf, Anda dinyatakan TIDAK LULUS.');
        $sheet->setCellValue('F3', 'Anda dapat mengikuti ujian perbaikan pada bulan Agustus 2024.');
        $sheet->setCellValue('G3', ''); // Keterangan 3 kosong

        $sheet->setCellValue('A4', 'Budi Santoso');
        $sheet->setCellValue('B4', '2021003');
        $sheet->setCellValue('C4', '10/03/2005');
        $sheet->setCellValue('D4', 'bersyarat');
        $sheet->setCellValue('E4', 'Anda dinyatakan LULUS BERSYARAT.');
        $sheet->setCellValue('F4', 'Harap melengkapi nilai mata pelajaran Matematika paling lambat 15 Juli 2024.');
        $sheet->setCellValue('G4', 'Hubungi wali kelas untuk informasi lebih lanjut.');

        // Style data dengan wrap text untuk keterangan
        $sheet->getStyle('E2:G4')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A2:G4')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);

        // Add note
        $sheet->setCellValue('A6', 'CATATAN PENTING:');
        $sheet->setCellValue('A7', '1. Format tanggal_lahir: DD/MM/YYYY (contoh: 15/06/2005)');
        $sheet->setCellValue('A8', '2. Status: lulus / tidak_lulus / bersyarat');
        $sheet->setCellValue('A9', '3. Password otomatis = tanggal_lahir');
        $sheet->setCellValue('A10', '4. Keterangan_1, keterangan_2, keterangan_3 adalah kolom terpisah');
        $sheet->setCellValue('A11', '5. Isi setiap kolom keterangan dengan 1 keterangan');
        $sheet->setCellValue('A12', '6. Jika keterangan kurang dari 3, boleh dikosongkan');
        $sheet->setCellValue('A13', '7. Jika butuh lebih dari 3 keterangan, tambah kolom sendiri (keterangan_4, keterangan_5, dst)');
        $sheet->setCellValue('A14', '8. Hapus baris contoh (baris 2-4) sebelum upload');

        $sheet->getStyle('A6:A14')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('FF0000');
        $sheet->getStyle('A10:A13')->getFont()->setBold(true)->getColor()->setRGB('0000FF');

        // Generate file
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_siswa_keterangan.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Export data siswa DAN keterangan ke Excel dengan kolom terpisah
     */
    public function exportSiswa($siswa_list)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set title
        $sheet->setCellValue('A1', 'DATA SISWA & KETERANGAN - PENGUMUMAN KELULUSAN');
        $sheet->mergeCells('A1:G1');
        
        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E75B6']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ];
        $sheet->getStyle('A1:G1')->applyFromArray($titleStyle);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Set header
        $sheet->setCellValue('A2', 'Nama');
        $sheet->setCellValue('B2', 'NIS');
        $sheet->setCellValue('C2', 'Tanggal Lahir');
        $sheet->setCellValue('D2', 'Status');
        $sheet->setCellValue('E2', 'Keterangan 1');
        $sheet->setCellValue('F2', 'Keterangan 2');
        $sheet->setCellValue('G2', 'Keterangan 3');

        // Style header
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ];
        $sheet->getStyle('A2:G2')->applyFromArray($headerStyle);

        // Fill data
        $row = 3;
        foreach ($siswa_list as $siswa) {
            // Get keterangan untuk siswa ini
            $keterangan_list = $this->keteranganModel->getKeteranganBySiswaId($siswa['id']);
            
            $sheet->setCellValue('A' . $row, $siswa['nama']);
            $sheet->setCellValue('B' . $row, $siswa['nis']);
            $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($siswa['tanggal_lahir']))); // Format DD/MM/YYYY
            $sheet->setCellValue('D' . $row, strtoupper($siswa['status']));
            
            // Isi kolom keterangan terpisah
            if (!empty($keterangan_list)) {
                // Keterangan 1
                $sheet->setCellValue('E' . $row, $keterangan_list[0]['isi_keterangan'] ?? '');
                
                // Keterangan 2
                $sheet->setCellValue('F' . $row, $keterangan_list[1]['isi_keterangan'] ?? '');
                
                // Keterangan 3
                $sheet->setCellValue('G' . $row, $keterangan_list[2]['isi_keterangan'] ?? '');
                
                // Jika ada lebih dari 3 keterangan, tambah kolom dinamis
                if (count($keterangan_list) > 3) {
                    $col_index = 7; // Mulai dari kolom H (index 7)
                    for ($i = 3; $i < count($keterangan_list); $i++) {
                        $col_letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col_index);
                        
                        // Set header jika belum ada
                        if ($row == 3) {
                            $sheet->setCellValue($col_letter . '2', 'Keterangan ' . ($i + 1));
                            $sheet->getStyle($col_letter . '2')->applyFromArray($headerStyle);
                            $sheet->getColumnDimension($col_letter)->setWidth(50);
                        }
                        
                        $sheet->setCellValue($col_letter . $row, $keterangan_list[$i]['isi_keterangan']);
                        $col_index++;
                    }
                }
            }

            // Style status dengan warna
            $statusStyle = [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ]
            ];

            if ($siswa['status'] === 'lulus') {
                $statusStyle['fill'] = [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'C6EFCE']
                ];
                $statusStyle['font'] = ['color' => ['rgb' => '006100']];
            } elseif ($siswa['status'] === 'tidak_lulus') {
                $statusStyle['fill'] = [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFC7CE']
                ];
                $statusStyle['font'] = ['color' => ['rgb' => '9C0006']];
            } else {
                $statusStyle['fill'] = [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFEB9C']
                ];
                $statusStyle['font'] = ['color' => ['rgb' => '9C6500']];
            }

            $sheet->getStyle('D' . $row)->applyFromArray($statusStyle);
            $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ]
            ]);
            
            // Wrap text untuk keterangan
            $sheet->getStyle('E' . $row . ':G' . $row)->getAlignment()->setWrapText(true);

            $row++;
        }

        // Set column width
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(50);
        $sheet->getColumnDimension('F')->setWidth(50);
        $sheet->getColumnDimension('G')->setWidth(50);

        // Generate file
        $writer = new Xlsx($spreadsheet);
        $filename = 'data_siswa_keterangan_' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Convert date format ke YYYY-MM-DD
     * Handle Excel serial date dan berbagai format tanggal
     */
    private function convertDateFormat($date)
    {
        try {
            // Trim whitespace
            $date = trim($date);
            
            // Jika kosong
            if (empty($date)) {
                return false;
            }
            
            // 1. Cek apakah Excel serial number (angka murni tanpa karakter)
            if (is_numeric($date) && $date > 0) {
                try {
                    $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date);
                    return $dateObj->format('Y-m-d');
                } catch (\Exception $e) {
                    // Jika gagal, lanjut ke format lain
                }
            }
            
            // 2. Coba parse manual dengan berbagai format
            // Format prioritas: DD/MM/YYYY (format utama kita)
            $formats = [
                'd/m/Y',      // 15/06/2005
                'd-m-Y',      // 15-06-2005
                'd/m/y',      // 15/06/05
                'd-m-y',      // 15-06-05
                'Y-m-d',      // 2005-06-15 (database format)
                'm/d/Y',      // 06/15/2005 (US format)
                'm-d-Y',      // 06-15-2005
                'Y/m/d',      // 2005/06/15
            ];
            
            foreach ($formats as $format) {
                $dateObj = \DateTime::createFromFormat($format, $date);
                if ($dateObj !== false && $dateObj->format($format) === $date) {
                    return $dateObj->format('Y-m-d');
                }
            }
            
            // 3. Coba dengan strtotime sebagai fallback
            $timestamp = strtotime($date);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
            
            return false;
            
        } catch (\Exception $e) {
            log_message('error', 'Date conversion error: ' . $e->getMessage() . ' for date: ' . $date);
            return false;
        }
    }
}