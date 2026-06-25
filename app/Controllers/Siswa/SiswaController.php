<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Services\SiswaService;
use App\Services\KeteranganService;
use App\Models\PengaturanModel;

class SiswaController extends BaseController
{
    protected $siswaService;
    protected $keteranganService;
    protected $pengaturanModel;
    protected $session;

    public function __construct()
    {
        $this->siswaService = new SiswaService();
        $this->keteranganService = new KeteranganService();
        $this->pengaturanModel = new PengaturanModel();
        $this->session = session();
    }

    /**
     * Halaman Login Siswa
     */
    public function login()
    {
        // CLEAR SESSION ADMIN jika ada (penting!)
        if ($this->session->has('admin_logged_in')) {
            $this->session->remove(['admin_id', 'admin_username', 'admin_logged_in']);
        }
        
        // Jika sudah login sebagai siswa, redirect ke hasil
        if ($this->session->has('siswa_logged_in') && $this->session->get('siswa_logged_in') === true) {
            return redirect()->to(base_url('hasil'));
        }

        // CEK JADWAL PENGUMUMAN
        $akses = $this->pengaturanModel->isPengumumanAccessible();
        
        $data = [
            'title' => 'Pengumuman Kelulusan Siswa',
            'akses' => $akses, // Kirim info akses ke view
            'pengaturan' => $this->pengaturanModel->getAllSettings()
        ];

        return view('siswa/login', $data);
    }

    /**
     * Verifikasi Login Siswa
     */
    public function verify()
    {
        // CEK JADWAL DULU SEBELUM VERIFIKASI
        $akses = $this->pengaturanModel->isPengumumanAccessible();
        
        if (!$akses['accessible']) {
            return redirect()->to(base_url('login'))->with('error', 'Pengumuman belum dapat diakses pada saat ini.');
        }

        $validation = \Config\Services::validation();

        // Validasi Input
        $rules = [
            'nis' => [
                'rules' => 'required|min_length[5]',
                'errors' => [
                    'required' => 'NIS wajib diisi',
                    'min_length' => 'NIS minimal 5 karakter'
                ]
            ],
            'tanggal_lahir' => [
                'rules' => 'required|exact_length[8]|numeric',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi',
                    'exact_length' => 'Format tanggal lahir harus DDMMYYYY (8 digit)',
                    'numeric' => 'Tanggal lahir harus berupa angka'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $nis = $this->request->getPost('nis');
        $tanggal_lahir_input = $this->request->getPost('tanggal_lahir');

        // Konversi DDMMYYYY ke YYYY-MM-DD
        $tanggal_lahir = $this->convertDDMMYYYYtoYMD($tanggal_lahir_input);
        
        if (!$tanggal_lahir) {
            return redirect()->back()->withInput()->with('error', 'Format tanggal lahir tidak valid. Gunakan format DDMMYYYY (contoh: 15062005)');
        }

        // Verifikasi via service
        $result = $this->siswaService->verifySiswa($nis, $tanggal_lahir);

        if ($result['success']) {
            // Set session siswa
            $sessionData = [
                'siswa_id' => $result['siswa']['id'],
                'siswa_nis' => $result['siswa']['nis'],
                'siswa_nama' => $result['siswa']['nama'],
                'siswa_logged_in' => true
            ];
            $this->session->set($sessionData);

            return redirect()->to(base_url('hasil'));
        } else {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }
    }

    /**
     * Halaman Hasil Kelulusan
     */
    public function hasil()
    {
        // CEK JADWAL
        $akses = $this->pengaturanModel->isPengumumanAccessible();
        
        if (!$akses['accessible']) {
            $this->session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Pengumuman sudah tidak dapat diakses.');
        }

        $siswa_id = $this->session->get('siswa_id');
        
        // Ambil data siswa lengkap
        $siswa = $this->siswaService->getSiswaById($siswa_id);
        
        if (!$siswa) {
            $this->session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Data siswa tidak ditemukan');
        }

        // Ambil keterangan
        $keterangan_list = $this->keteranganService->getKeteranganBySiswaId($siswa_id);

        $data = [
            'title' => 'Hasil Kelulusan',
            'siswa' => $siswa,
            'keterangan_list' => $keterangan_list
        ];

        return view('siswa/hasil', $data);
    }

    /**
     * Logout Siswa
     */
    public function logout()
    {
        $this->session->remove(['siswa_id', 'siswa_nis', 'siswa_nama', 'siswa_logged_in']);
        $this->session->destroy();

        return redirect()->to(base_url('login'))->with('success', 'Anda telah logout');
    }

    /**
     * Convert format DDMMYYYY ke YYYY-MM-DD
     * 
     * @param string $ddmmyyyy Format DDMMYYYY (contoh: 15062005)
     * @return string|false Format YYYY-MM-DD atau false jika gagal
     */
    private function convertDDMMYYYYtoYMD($ddmmyyyy)
    {
        // Validasi input
        if (strlen($ddmmyyyy) !== 8) {
            return false;
        }

        // Ekstrak bagian tanggal
        $day = substr($ddmmyyyy, 0, 2);
        $month = substr($ddmmyyyy, 2, 2);
        $year = substr($ddmmyyyy, 4, 4);

        // Validasi apakah tanggal valid
        if (!checkdate($month, $day, $year)) {
            return false;
        }

        // Return format YYYY-MM-DD
        return sprintf('%s-%s-%s', $year, $month, $day);
    }
}