<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\SiswaService;
use App\Services\KeteranganService;

class SiswaController extends BaseController
{
    protected $siswaService;
    protected $keteranganService;
    protected $session;

    public function __construct()
    {
        $this->siswaService = new SiswaService();
        $this->keteranganService = new KeteranganService();
        $this->session = session();
    }

    /**
     * List Semua Siswa
     */
    public function index()
    {
        $data = [
            'title' => 'Daftar Siswa',
            'siswa_list' => $this->siswaService->getAllSiswa()
        ];

        return view('admin/siswa/index', $data);
    }

    /**
     * Form Create/Edit Siswa (1 FORM UNTUK CREATE & EDIT)
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Siswa',
            'siswa' => null, // Null untuk mode create
            'action' => base_url('admin/siswa/store')
        ];

        return view('admin/siswa/form', $data);
    }

    /**
     * Form Edit Siswa (MENGGUNAKAN FORM YANG SAMA DENGAN CREATE)
     */
    public function edit($id)
    {
        $siswa = $this->siswaService->getSiswaById($id);

        if (!$siswa) {
            return redirect()->to(base_url('admin/siswa'))->with('error', 'Data siswa tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Siswa',
            'siswa' => $siswa, // Ada data untuk mode edit
            'action' => base_url('admin/siswa/update/' . $id)
        ];

        return view('admin/siswa/form', $data);
    }

    /**
     * Simpan Data Siswa Baru
     */
    public function store()
    {
        $validation = \Config\Services::validation();

        // Validasi Input
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter',
                    'max_length' => 'Nama maksimal 255 karakter'
                ]
            ],
            'nis' => [
                'rules' => 'required|is_unique[siswa.nis]|min_length[5]|max_length[50]',
                'errors' => [
                    'required' => 'NIS wajib diisi',
                    'is_unique' => 'NIS sudah terdaftar',
                    'min_length' => 'NIS minimal 5 karakter',
                    'max_length' => 'NIS maksimal 50 karakter'
                ]
            ],
            'tanggal_lahir' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi',
                    'valid_date' => 'Format tanggal tidak valid'
                ]
            ],
            'status' => [
                'rules' => 'required|in_list[lulus,tidak_lulus,bersyarat]',
                'errors' => [
                    'required' => 'Status wajib dipilih',
                    'in_list' => 'Status tidak valid'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $data = [
            'nama' => $this->request->getPost('nama'),
            'nis' => $this->request->getPost('nis'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'status' => $this->request->getPost('status'),
        ];

        // Simpan via service
        $result = $this->siswaService->createSiswa($data);

        if ($result) {
            return redirect()->to(base_url('admin/siswa'))->with('success', 'Data siswa berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data siswa');
        }
    }

    /**
     * Update Data Siswa
     */
    public function update($id)
    {
        $validation = \Config\Services::validation();

        // Validasi Input
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter',
                    'max_length' => 'Nama maksimal 255 karakter'
                ]
            ],
            'nis' => [
                'rules' => 'required|is_unique[siswa.nis,id,' . $id . ']|min_length[5]|max_length[50]',
                'errors' => [
                    'required' => 'NIS wajib diisi',
                    'is_unique' => 'NIS sudah terdaftar',
                    'min_length' => 'NIS minimal 5 karakter',
                    'max_length' => 'NIS maksimal 50 karakter'
                ]
            ],
            'tanggal_lahir' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi',
                    'valid_date' => 'Format tanggal tidak valid'
                ]
            ],
            'status' => [
                'rules' => 'required|in_list[lulus,tidak_lulus,bersyarat]',
                'errors' => [
                    'required' => 'Status wajib dipilih',
                    'in_list' => 'Status tidak valid'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $data = [
            'nama' => $this->request->getPost('nama'),
            'nis' => $this->request->getPost('nis'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'status' => $this->request->getPost('status'),
        ];

        // Update via service
        $result = $this->siswaService->updateSiswa($id, $data);

        if ($result) {
            return redirect()->to(base_url('admin/siswa'))->with('success', 'Data siswa berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data siswa');
        }
    }

    /**
     * Hapus Data Siswa
     */
    public function delete($id)
    {
        $result = $this->siswaService->deleteSiswa($id);

        if ($result) {
            return redirect()->to(base_url('admin/siswa'))->with('success', 'Data siswa berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data siswa');
        }
    }

    /**
     * Detail Siswa + Keterangan
     */
    public function detail($id)
    {
        $siswa = $this->siswaService->getSiswaById($id);

        if (!$siswa) {
            return redirect()->to(base_url('admin/siswa'))->with('error', 'Data siswa tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Siswa',
            'siswa' => $siswa,
            'keterangan_list' => $this->keteranganService->getKeteranganBySiswaId($id)
        ];

        return view('admin/siswa/detail', $data);
    }
}