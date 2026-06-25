<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\SiswaService;

class SiswaApiController extends BaseController
{
    protected $siswaService;

    public function __construct()
    {
        $this->siswaService = new SiswaService();
    }

    /**
     * Check NIS (untuk validasi real-time)
     */
    public function checkNis()
    {
        $nis = $this->request->getPost('nis');

        if (empty($nis)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'NIS tidak boleh kosong'
            ]);
        }

        $exists = $this->siswaService->checkNisExists($nis);

        return $this->response->setJSON([
            'success' => true,
            'exists' => $exists
        ]);
    }
}