<?php

namespace App\Services;

use App\Models\KeteranganModel;
use App\Models\SiswaModel;

class KeteranganService
{
    protected $keteranganModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->keteranganModel = new KeteranganModel();
        $this->siswaModel = new SiswaModel();
    }

    /**
     * Get keterangan by ID
     */
    public function getKeteranganById($id)
    {
        return $this->keteranganModel->getKeteranganWithSiswa($id);
    }

    /**
     * Get keterangan by Siswa ID
     */
    public function getKeteranganBySiswaId($siswa_id)
    {
        return $this->keteranganModel->getKeteranganBySiswaId($siswa_id);
    }

    /**
     * Create keterangan
     */
    public function createKeterangan($data)
    {
        // Validasi siswa exists
        $siswa = $this->siswaModel->getSiswaById($data['siswa_id']);
        if (!$siswa) {
            return false;
        }

        // Validasi isi keterangan tidak kosong
        if (empty($data['isi_keterangan']) || empty(trim($data['isi_keterangan']))) {
            return false;
        }

        return $this->keteranganModel->createKeterangan($data);
    }

    /**
     * Update keterangan
     */
    public function updateKeterangan($id, $data)
    {
        // Validasi keterangan exists
        $keterangan = $this->keteranganModel->getKeteranganById($id);
        if (!$keterangan) {
            return false;
        }

        // Validasi isi keterangan tidak kosong
        if (empty($data['isi_keterangan']) || empty(trim($data['isi_keterangan']))) {
            return false;
        }

        return $this->keteranganModel->updateKeterangan($id, $data);
    }

    /**
     * Delete keterangan
     */
    public function deleteKeterangan($id)
    {
        // Validasi keterangan exists
        $keterangan = $this->keteranganModel->getKeteranganById($id);
        if (!$keterangan) {
            return false;
        }

        return $this->keteranganModel->deleteKeterangan($id);
    }

    /**
     * Delete semua keterangan by Siswa ID
     */
    public function deleteKeteranganBySiswaId($siswa_id)
    {
        return $this->keteranganModel->deleteKeteranganBySiswaId($siswa_id);
    }

    /**
     * Count keterangan by Siswa ID
     */
    public function countKeteranganBySiswaId($siswa_id)
    {
        return $this->keteranganModel->countKeteranganBySiswaId($siswa_id);
    }

    /**
     * Batch insert keterangan
     */
    public function batchInsertKeterangan($siswa_id, $keterangan_array)
    {
        // Validasi siswa exists
        $siswa = $this->siswaModel->getSiswaById($siswa_id);
        if (!$siswa) {
            return false;
        }

        $dataArray = [];
        foreach ($keterangan_array as $isi_keterangan) {
            if (!empty(trim($isi_keterangan))) {
                $dataArray[] = [
                    'siswa_id' => $siswa_id,
                    'isi_keterangan' => trim($isi_keterangan)
                ];
            }
        }

        if (empty($dataArray)) {
            return false;
        }

        return $this->keteranganModel->batchInsertKeterangan($dataArray);
    }
}