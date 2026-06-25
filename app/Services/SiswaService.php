<?php

namespace App\Services;

use App\Models\SiswaModel;

class SiswaService
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    /**
     * Get semua siswa
     */
    public function getAllSiswa()
    {
        return $this->siswaModel->getAllSiswa();
    }

    /**
     * Get siswa by ID
     */
    public function getSiswaById($id)
    {
        return $this->siswaModel->getSiswaById($id);
    }

    /**
     * Get siswa by NIS
     */
    public function getSiswaByNis($nis)
    {
        return $this->siswaModel->getSiswaByNis($nis);
    }

    /**
     * Create siswa baru
     */
    public function createSiswa($data)
    {
        // Validasi business logic
        if (empty($data['nama']) || empty($data['nis']) || empty($data['tanggal_lahir'])) {
            return false;
        }

        // Check NIS duplikat
        if ($this->siswaModel->isNisExists($data['nis'])) {
            return false;
        }

        // Insert via model (TANPA password - langsung pakai tanggal_lahir)
        return $this->siswaModel->createSiswa($data);
    }

    /**
     * Update siswa
     */
    public function updateSiswa($id, $data)
    {
        // Validasi siswa exists
        $siswa = $this->siswaModel->getSiswaById($id);
        if (!$siswa) {
            return false;
        }

        // Check NIS duplikat (exclude current ID)
        if (isset($data['nis']) && $this->siswaModel->isNisExists($data['nis'], $id)) {
            return false;
        }

        // Update siswa (TANPA update password)
        return $this->siswaModel->updateSiswa($id, $data);
    }

    /**
     * Delete siswa
     */
    public function deleteSiswa($id)
    {
        // Validasi siswa exists
        $siswa = $this->siswaModel->getSiswaById($id);
        if (!$siswa) {
            return false;
        }

        // Delete (keterangan akan terhapus otomatis karena CASCADE)
        return $this->siswaModel->deleteSiswa($id);
    }

    /**
     * Verify login siswa
     * 
     * @param string $nis NIS siswa
     * @param string $tanggal_lahir Format YYYY-MM-DD (sudah dikonversi dari DDMMYYYY)
     * @return array Result dengan success status dan data siswa
     */
    public function verifySiswa($nis, $tanggal_lahir)
    {
        // Cari siswa by NIS
        $siswa = $this->siswaModel->getSiswaByNis($nis);

        if (!$siswa) {
            return [
                'success' => false,
                'message' => 'NIS tidak ditemukan'
            ];
        }

        // Bandingkan tanggal_lahir langsung (tanpa password_verify)
        // $tanggal_lahir sudah dalam format YYYY-MM-DD dari controller
        if ($siswa['tanggal_lahir'] === $tanggal_lahir) {
            return [
                'success' => true,
                'siswa' => $siswa,
                'message' => 'Login berhasil'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Tanggal lahir tidak sesuai'
            ];
        }
    }

    /**
     * Check apakah NIS sudah ada
     */
    public function checkNisExists($nis, $excludeId = null)
    {
        return $this->siswaModel->isNisExists($nis, $excludeId);
    }

    /**
     * Get total siswa
     */
    public function getTotalSiswa()
    {
        return $this->siswaModel->getTotalSiswa();
    }

    /**
     * Get total siswa by status
     */
    public function getTotalByStatus($status)
    {
        return $this->siswaModel->getTotalByStatus($status);
    }

    /**
     * Get siswa by status
     */
    public function getSiswaByStatus($status)
    {
        return $this->siswaModel->getSiswaByStatus($status);
    }

    /**
     * Search siswa
     */
    public function searchSiswa($keyword)
    {
        return $this->siswaModel->searchSiswa($keyword);
    }

    /**
     * Get statistik untuk dashboard
     */
    public function getStatistik()
    {
        return $this->siswaModel->getStatistik();
    }

    /**
     * Batch insert siswa (untuk import Excel)
     */
    public function batchInsertSiswa($dataArray)
    {
        $imported = 0;
        $skipped = 0;

        foreach ($dataArray as $data) {
            // Validasi data
            if (empty($data['nama']) || empty($data['nis']) || empty($data['tanggal_lahir'])) {
                $skipped++;
                continue;
            }

            // Check NIS duplikat
            if ($this->siswaModel->isNisExists($data['nis'])) {
                $skipped++;
                continue;
            }

            // Insert (TANPA set password)
            if ($this->siswaModel->createSiswa($data)) {
                $imported++;
            } else {
                $skipped++;
            }
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped
        ];
    }

    /**
     * Get siswa with keterangan count
     */
    public function getSiswaWithKeteranganCount()
    {
        return $this->siswaModel->getSiswaWithKeteranganCount();
    }

    /**
     * Bulk update status siswa
     */
    public function bulkUpdateStatus($siswa_ids, $status)
    {
        return $this->siswaModel->bulkUpdateStatus($siswa_ids, $status);
    }

    /**
     * Get siswa for export
     */
    public function getSiswaForExport()
    {
        return $this->siswaModel->getSiswaForExport();
    }
}