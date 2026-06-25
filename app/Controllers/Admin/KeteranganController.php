<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\KeteranganService;
use App\Services\SiswaService;

class KeteranganController extends BaseController
{
    protected $keteranganService;
    protected $siswaService;
    protected $session;

    public function __construct()
    {
        $this->keteranganService = new KeteranganService();
        $this->siswaService = new SiswaService();
        $this->session = session();
    }

    /**
     * Tambah Keterangan untuk Siswa
     */
    public function create($siswa_id)
    {
        $validation = \Config\Services::validation();

        // Validasi siswa exists
        $siswa = $this->siswaService->getSiswaById($siswa_id);
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan');
        }

        // Validasi input keterangan (bisa multiple)
        $keterangan_array = $this->request->getPost('isi_keterangan');

        if (empty($keterangan_array)) {
            return redirect()->back()->with('error', 'Keterangan wajib diisi minimal 1');
        }

        $success_count = 0;
        foreach ($keterangan_array as $isi_keterangan) {
            if (!empty(trim($isi_keterangan))) {
                $data = [
                    'siswa_id' => $siswa_id,
                    'isi_keterangan' => trim($isi_keterangan)
                ];
                
                $result = $this->keteranganService->createKeterangan($data);
                if ($result) {
                    $success_count++;
                }
            }
        }

        if ($success_count > 0) {
            return redirect()->to(base_url('admin/siswa/detail/' . $siswa_id))->with('success', $success_count . ' keterangan berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan keterangan');
        }
    }

    /**
     * Form Edit Keterangan
     */
    public function edit($id)
    {
        $keterangan = $this->keteranganService->getKeteranganById($id);

        if (!$keterangan) {
            return redirect()->back()->with('error', 'Data keterangan tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Keterangan',
            'keterangan' => $keterangan
        ];

        return view('admin/keterangan/edit', $data);
    }

    /**
     * Update Keterangan
     */
    public function update($id)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'isi_keterangan' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Keterangan wajib diisi',
                    'min_length' => 'Keterangan minimal 3 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $keterangan = $this->keteranganService->getKeteranganById($id);
        if (!$keterangan) {
            return redirect()->back()->with('error', 'Data keterangan tidak ditemukan');
        }

        $data = [
            'isi_keterangan' => $this->request->getPost('isi_keterangan')
        ];

        $result = $this->keteranganService->updateKeterangan($id, $data);

        if ($result) {
            return redirect()->to(base_url('admin/siswa/detail/' . $keterangan['siswa_id']))->with('success', 'Keterangan berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate keterangan');
        }
    }

    /**
     * Hapus Keterangan
     */
    public function delete($id)
    {
        $keterangan = $this->keteranganService->getKeteranganById($id);
        
        if (!$keterangan) {
            return redirect()->back()->with('error', 'Data keterangan tidak ditemukan');
        }

        $siswa_id = $keterangan['siswa_id'];
        $result = $this->keteranganService->deleteKeterangan($id);

        if ($result) {
            return redirect()->to(base_url('admin/siswa/detail/' . $siswa_id))->with('success', 'Keterangan berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus keterangan');
        }
    }

    /**
     * Get Keterangan by Siswa ID (untuk AJAX)
     */
    public function getBySiswa($siswa_id)
    {
        $keterangan_list = $this->keteranganService->getKeteranganBySiswaId($siswa_id);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $keterangan_list
        ]);
    }
}