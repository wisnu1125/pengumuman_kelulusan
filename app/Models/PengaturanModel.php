<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['key', 'value', 'description'];

    /**
     * Get setting by key
     * 
     * @param string $key
     * @return string|null
     */
    public function getSetting($key)
    {
        $setting = $this->where('key', $key)->first();
        return $setting ? $setting['value'] : null;
    }

    /**
     * Update setting
     * 
     * @param string $key
     * @param string $value
     * @return bool
     */
    public function updateSetting($key, $value)
    {
        $setting = $this->where('key', $key)->first();
        
        if ($setting) {
            return $this->update($setting['id'], ['value' => $value]);
        } else {
            return $this->insert(['key' => $key, 'value' => $value]);
        }
    }

    /**
     * Get all settings as key-value array
     * 
     * @return array
     */
    public function getAllSettings()
    {
        $settings = $this->findAll();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting['key']] = $setting['value'];
        }
        
        return $result;
    }

    /**
     * Check if pengumuman is accessible now
     * 
     * @return array ['accessible' => bool, 'status' => string, 'message' => string]
     */
    public function isPengumumanAccessible()
    {
        $status = $this->getSetting('pengumuman_status');
        $mulai = $this->getSetting('pengumuman_mulai');
        $selesai = $this->getSetting('pengumuman_selesai');
        
        $now = date('Y-m-d H:i:s');
        
        // Jika status nonaktif
        if ($status === 'nonaktif') {
            return [
                'accessible' => false,
                'status' => 'nonaktif',
                'message' => $this->getSetting('pengumuman_pesan_belum_aktif'),
                'mulai' => null,
                'selesai' => null
            ];
        }
        
        // Jika status aktif (tanpa batas waktu)
        if ($status === 'aktif') {
            return [
                'accessible' => true,
                'status' => 'aktif',
                'message' => null,
                'mulai' => null,
                'selesai' => null
            ];
        }
        
        // Jika status terjadwal
        if ($status === 'terjadwal') {
            // Belum dimulai
            if ($mulai && $now < $mulai) {
                return [
                    'accessible' => false,
                    'status' => 'belum_dimulai',
                    'message' => $this->getSetting('pengumuman_pesan_belum_aktif'),
                    'mulai' => $mulai,
                    'selesai' => $selesai
                ];
            }
            
            // Sudah berakhir
            if ($selesai && $now > $selesai) {
                return [
                    'accessible' => false,
                    'status' => 'sudah_berakhir',
                    'message' => $this->getSetting('pengumuman_pesan_sudah_berakhir'),
                    'mulai' => $mulai,
                    'selesai' => $selesai
                ];
            }
            
            // Sedang aktif
            return [
                'accessible' => true,
                'status' => 'terjadwal_aktif',
                'message' => null,
                'mulai' => $mulai,
                'selesai' => $selesai
            ];
        }
        
        // Default: tidak accessible
        return [
            'accessible' => false,
            'status' => 'unknown',
            'message' => 'Status pengumuman tidak valid',
            'mulai' => null,
            'selesai' => null
        ];
    }
}