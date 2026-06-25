<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ExcelService;
use App\Services\SiswaService;

class ExcelController extends BaseController
{
    protected $excelService;
    protected $siswaService;
    protected $session;

    public function __construct()
    {
        $this->excelService = new ExcelService();
        $this->siswaService = new SiswaService();
        $this->session = session();
    }

    /**
     * Form Import Excel
     */
    public function importForm()
    {
        $data = [
            'title' => 'Import Data Siswa dari Excel'
        ];

        return view('admin/excel/import', $data);
    }

    /**
 * Proses Import Excel
 */
public function processImport()
{
    $validation = \Config\Services::validation();

    // Validasi file upload
    $rules = [
        'excel_file' => [
            'rules' => 'uploaded[excel_file]|ext_in[excel_file,xlsx,xls]|max_size[excel_file,2048]',
            'errors' => [
                'uploaded' => 'File Excel wajib diupload',
                'ext_in' => 'File harus berformat .xlsx atau .xls',
                'max_size' => 'Ukuran file maksimal 2MB'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->with('errors', $validation->getErrors());
    }

    $file = $this->request->getFile('excel_file');

    if (!$file->isValid()) {
        return redirect()->back()->with('error', 'File tidak valid');
    }

    // Proses import via service
    $result = $this->excelService->importSiswa($file);

    if ($result['success']) {
        $message = 'Import berhasil! ' . $result['imported'] . ' siswa berhasil ditambahkan';
        
        if ($result['keterangan_imported'] > 0) {
            $message .= ', ' . $result['keterangan_imported'] . ' keterangan berhasil ditambahkan';
        }
        
        if ($result['skipped'] > 0) {
            $message .= ', ' . $result['skipped'] . ' data dilewati (NIS duplikat atau data tidak valid)';
        }
        
        return redirect()->to(base_url('admin/siswa'))->with('success', $message);
    } else {
        return redirect()->back()->with('error', 'Gagal import data: ' . $result['message']);
    }
}

    /**
     * Download Template Excel
     */
    public function downloadTemplate()
    {
        return $this->excelService->downloadTemplate();
    }

    /**
     * Export Data Siswa ke Excel (Optional)
     */
    public function exportSiswa()
    {
        $siswa_list = $this->siswaService->getAllSiswa();
        return $this->excelService->exportSiswa($siswa_list);
    }
}