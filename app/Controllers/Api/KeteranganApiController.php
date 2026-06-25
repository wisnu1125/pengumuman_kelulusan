<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\KeteranganService;

class KeteranganApiController extends BaseController
{
    protected $keteranganService;

    public function __construct()
    {
        $this->keteranganService = new KeteranganService();
    }

    /**
     * Get Keterangan by Siswa ID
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