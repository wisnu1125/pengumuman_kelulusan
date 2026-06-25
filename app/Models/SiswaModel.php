<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nama',
        'nis',
        'tanggal_lahir',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $beforeUpdate = [];
    protected $afterInsert = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get semua siswa
     */
    public function getAllSiswa()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get siswa by ID
     */
    public function getSiswaById($id)
    {
        return $this->find($id);
    }

    /**
     * Get siswa by NIS
     */
    public function getSiswaByNis($nis)
    {
        return $this->where('nis', $nis)->first();
    }

    /**
     * Create siswa baru
     */
    public function createSiswa($data)
    {
        return $this->insert($data);
    }

    /**
     * Update siswa
     */
    public function updateSiswa($id, $data)
    {
        return $this->update($id, $data);
    }

    /**
     * Delete siswa
     */
    public function deleteSiswa($id)
    {
        return $this->delete($id);
    }

    /**
     * Check apakah NIS sudah ada (untuk validasi unique)
     */
    public function isNisExists($nis, $excludeId = null)
    {
        $builder = $this->where('nis', $nis);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Get total siswa
     */
    public function getTotalSiswa()
    {
        return $this->countAll();
    }

    /**
     * Get total siswa by status
     */
    public function getTotalByStatus($status)
    {
        return $this->where('status', $status)->countAllResults();
    }

    /**
     * Get siswa by status
     */
    public function getSiswaByStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Search siswa (by nama or nis)
     */
    public function searchSiswa($keyword)
    {
        return $this->groupStart()
                    ->like('nama', $keyword)
                    ->orLike('nis', $keyword)
                    ->groupEnd()
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Get siswa with keterangan count
     */
    public function getSiswaWithKeteranganCount()
    {
        return $this->select('siswa.*, COUNT(keterangan.id) as total_keterangan')
                    ->join('keterangan', 'keterangan.siswa_id = siswa.id', 'left')
                    ->groupBy('siswa.id')
                    ->orderBy('siswa.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Verify login siswa (check NIS dan tanggal_lahir)
     * 
     * @param string $nis NIS siswa
     * @param string $tanggal_lahir Format YYYY-MM-DD
     * @return array Result dengan success status dan data siswa
     */
    public function verifySiswa($nis, $tanggal_lahir)
    {
        $siswa = $this->getSiswaByNis($nis);

        if (!$siswa) {
            return [
                'success' => false,
                'message' => 'NIS tidak ditemukan'
            ];
        }

        // Bandingkan tanggal lahir (format YYYY-MM-DD)
        if ($siswa['tanggal_lahir'] === $tanggal_lahir) {
            return [
                'success' => true,
                'siswa' => $siswa
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Tanggal lahir tidak sesuai'
            ];
        }
    }

    /**
     * Batch insert siswa (untuk import Excel)
     */
    public function batchInsertSiswa($dataArray)
    {
        return $this->insertBatch($dataArray);
    }

    /**
     * Get siswa untuk export Excel
     */
    public function getSiswaForExport()
    {
        return $this->select('nama, nis, tanggal_lahir, status')
                    ->orderBy('nama', 'ASC')
                    ->findAll();
    }

    /**
     * Get statistik siswa (untuk dashboard)
     */
    public function getStatistik()
    {
        return [
            'total' => $this->getTotalSiswa(),
            'lulus' => $this->getTotalByStatus('lulus'),
            'tidak_lulus' => $this->getTotalByStatus('tidak_lulus'),
            'bersyarat' => $this->getTotalByStatus('bersyarat'),
            'persentase_lulus' => $this->getTotalSiswa() > 0 
                ? round(($this->getTotalByStatus('lulus') / $this->getTotalSiswa()) * 100, 2) 
                : 0
        ];
    }

    /**
     * Update status siswa (bulk update)
     */
    public function bulkUpdateStatus($siswa_ids, $status)
    {
        return $this->whereIn('id', $siswa_ids)
                    ->set(['status' => $status])
                    ->update();
    }

    /**
     * Delete siswa by NIS array (untuk import update)
     */
    public function deleteBySiswaIds($siswa_ids)
    {
        return $this->whereIn('id', $siswa_ids)->delete();
    }
}