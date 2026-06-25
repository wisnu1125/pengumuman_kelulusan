<?php

namespace App\Models;

use CodeIgniter\Model;

class KeteranganModel extends Model
{
    protected $table = 'keterangan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'siswa_id',
        'isi_keterangan'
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
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get semua keterangan
     */
    public function getAllKeterangan()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get keterangan by ID
     */
    public function getKeteranganById($id)
    {
        return $this->find($id);
    }

    /**
     * Get keterangan by Siswa ID
     */
    public function getKeteranganBySiswaId($siswa_id)
    {
        return $this->where('siswa_id', $siswa_id)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Get keterangan with siswa info
     */
    public function getKeteranganWithSiswa($id)
    {
        return $this->select('keterangan.*, siswa.nama, siswa.nis, siswa.status')
                    ->join('siswa', 'siswa.id = keterangan.siswa_id')
                    ->where('keterangan.id', $id)
                    ->first();
    }

    /**
     * Create keterangan baru
     */
    public function createKeterangan($data)
    {
        return $this->insert($data);
    }

    /**
     * Update keterangan
     */
    public function updateKeterangan($id, $data)
    {
        return $this->update($id, $data);
    }

    /**
     * Delete keterangan
     */
    public function deleteKeterangan($id)
    {
        return $this->delete($id);
    }

    /**
     * Delete semua keterangan by Siswa ID
     */
    public function deleteKeteranganBySiswaId($siswa_id)
    {
        return $this->where('siswa_id', $siswa_id)->delete();
    }

    /**
     * Count keterangan by Siswa ID
     */
    public function countKeteranganBySiswaId($siswa_id)
    {
        return $this->where('siswa_id', $siswa_id)->countAllResults();
    }

    /**
     * Batch insert keterangan (untuk multiple keterangan sekaligus)
     */
    public function batchInsertKeterangan($dataArray)
    {
        return $this->insertBatch($dataArray);
    }

    /**
     * Get keterangan with pagination
     */
    public function getKeteranganPaginated($perPage = 10, $page = 1)
    {
        return $this->select('keterangan.*, siswa.nama, siswa.nis')
                    ->join('siswa', 'siswa.id = keterangan.siswa_id')
                    ->orderBy('keterangan.created_at', 'DESC')
                    ->paginate($perPage);
    }

    /**
     * Search keterangan by keyword
     */
    public function searchKeterangan($keyword)
    {
        return $this->select('keterangan.*, siswa.nama, siswa.nis')
                    ->join('siswa', 'siswa.id = keterangan.siswa_id')
                    ->groupStart()
                    ->like('keterangan.isi_keterangan', $keyword)
                    ->orLike('siswa.nama', $keyword)
                    ->orLike('siswa.nis', $keyword)
                    ->groupEnd()
                    ->orderBy('keterangan.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get total keterangan
     */
    public function getTotalKeterangan()
    {
        return $this->countAll();
    }

    /**
     * Get keterangan grouped by siswa
     */
    public function getKeteranganGroupedBySiswa()
    {
        return $this->select('siswa.id, siswa.nama, siswa.nis, siswa.status, COUNT(keterangan.id) as total_keterangan')
                    ->join('siswa', 'siswa.id = keterangan.siswa_id')
                    ->groupBy('siswa.id')
                    ->orderBy('siswa.nama', 'ASC')
                    ->findAll();
    }

    /**
     * Get latest keterangan (untuk dashboard atau preview)
     */
    public function getLatestKeterangan($limit = 5)
    {
        return $this->select('keterangan.*, siswa.nama, siswa.nis')
                    ->join('siswa', 'siswa.id = keterangan.siswa_id')
                    ->orderBy('keterangan.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Update multiple keterangan by IDs
     */
    public function bulkUpdateKeterangan($keterangan_ids, $data)
    {
        return $this->whereIn('id', $keterangan_ids)
                    ->set($data)
                    ->update();
    }

    /**
     * Delete multiple keterangan by IDs
     */
    public function bulkDeleteKeterangan($keterangan_ids)
    {
        return $this->whereIn('id', $keterangan_ids)->delete();
    }

    /**
     * Check apakah keterangan belongs to siswa tertentu
     */
    public function isKeteranganBelongsToSiswa($keterangan_id, $siswa_id)
    {
        return $this->where('id', $keterangan_id)
                    ->where('siswa_id', $siswa_id)
                    ->countAllResults() > 0;
    }
}