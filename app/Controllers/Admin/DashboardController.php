<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\SiswaService;

class DashboardController extends BaseController
{
    protected $siswaService;
    protected $session;

    public function __construct()
    {
        $this->siswaService = new SiswaService();
        $this->session = session();
    }

    /**
     * Dashboard Admin
     */
    public function index()
    {
        // Ambil statistik
        $data = [
            'title' => 'Dashboard Admin',
            'admin_name' => $this->session->get('admin_username'),
            'total_siswa' => $this->siswaService->getTotalSiswa(),
            'total_lulus' => $this->siswaService->getTotalByStatus('lulus'),
            'total_tidak_lulus' => $this->siswaService->getTotalByStatus('tidak_lulus'),
            'total_bersyarat' => $this->siswaService->getTotalByStatus('bersyarat'),
        ];

        return view('admin/dashboard/index', $data);
    }
}