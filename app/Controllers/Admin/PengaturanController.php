<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaturanModel;

class PengaturanController extends BaseController
{
    protected $pengaturanModel;
    protected $session;

    public function __construct()
    {
        $this->pengaturanModel = new PengaturanModel();
        $this->session = session();
    }

    /**
     * Halaman Pengaturan Jadwal Pengumuman
     */
    public function index()
    {
        $data = [
            'title' => 'Pengaturan Jadwal Pengumuman',
            'pengaturan' => $this->pengaturanModel->getAllSettings(),
            'akses' => $this->pengaturanModel->isPengumumanAccessible()
        ];

        return view('admin/pengaturan/index', $data);
    }

    /**
     * Update Pengaturan
     */
    public function update()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'pengumuman_status' => [
                'rules' => 'required|in_list[aktif,nonaktif,terjadwal]',
                'errors' => [
                    'required' => 'Status pengumuman wajib dipilih',
                    'in_list' => 'Status tidak valid'
                ]
            ]
        ];

        // Jika status terjadwal, validasi tanggal
        $status = $this->request->getPost('pengumuman_status');
        
        if ($status === 'terjadwal') {
            $rules['pengumuman_mulai'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal mulai wajib diisi untuk status terjadwal'
                ]
            ];
            $rules['pengumuman_selesai'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal selesai wajib diisi untuk status terjadwal'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Update semua pengaturan
        $updates = [
            'pengumuman_status' => $this->request->getPost('pengumuman_status'),
            'pengumuman_mulai' => $this->request->getPost('pengumuman_mulai'),
            'pengumuman_selesai' => $this->request->getPost('pengumuman_selesai'),
            'pengumuman_judul' => $this->request->getPost('pengumuman_judul'),
            'pengumuman_pesan_belum_aktif' => $this->request->getPost('pengumuman_pesan_belum_aktif'),
            'pengumuman_pesan_sudah_berakhir' => $this->request->getPost('pengumuman_pesan_sudah_berakhir'),
        ];

        $success = true;
        foreach ($updates as $key => $value) {
            if (!$this->pengaturanModel->updateSetting($key, $value)) {
                $success = false;
            }
        }

        if ($success) {
            return redirect()->to(base_url('admin/pengaturan'))->with('success', 'Pengaturan berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate pengaturan');
        }
    }

    /**
     * Quick Toggle Status (AJAX)
     */
    public function toggleStatus()
    {
        $status = $this->request->getPost('status');
        
        if (!in_array($status, ['aktif', 'nonaktif', 'terjadwal'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Status tidak valid'
            ]);
        }

        $result = $this->pengaturanModel->updateSetting('pengumuman_status', $status);

        return $this->response->setJSON([
            'success' => $result,
            'message' => $result ? 'Status berhasil diubah' : 'Gagal mengubah status',
            'status' => $status
        ]);
    }
}