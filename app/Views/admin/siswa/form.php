<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    .form-header {
        background: linear-gradient(135deg, #124170 0%, #406AAF 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px 16px 0 0;
        margin: -20px -20px 25px -20px;
    }

    .form-header h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-label i {
        color: #406AAF;
        font-size: 14px;
    }

    .form-label .required {
        color: #dc2626;
    }

    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #406AAF;
        box-shadow: 0 0 0 4px rgba(64, 106, 175, 0.1);
    }

    .form-help {
        font-size: 11px;
        color: #64748b;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-help i {
        color: #94a3b8;
    }

    .info-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #3b82f6;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .info-box-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-box-content {
        font-size: 12px;
        color: #1e3a8a;
        margin: 0;
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 2px solid #e2e8f0;
        margin-top: 20px;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }

    .input-icon-wrapper .form-control {
        padding-left: 42px;
    }

    @media (max-width: 768px) {
        .form-header {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 10px;
        }

        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="card">
    <div class="form-header">
        <h5>
            <i class="fa-solid <?= isset($siswa) ? 'fa-pen-to-square' : 'fa-user-plus' ?>"></i>
            <?= isset($siswa) ? 'Edit Data Siswa' : 'Tambah Siswa Baru' ?>
        </h5>
    </div>

    <div class="card-body">
        <form action="<?= $action ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-user"></i>
                        Nama Lengkap 
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" 
                               class="form-control" 
                               name="nama" 
                               value="<?= old('nama', $siswa['nama'] ?? '') ?>" 
                               placeholder="Contoh: Ahmad Fauzi" 
                               required
                               autofocus>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-id-card"></i>
                        NIS (Nomor Induk Siswa) 
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-hashtag input-icon"></i>
                        <input type="text" 
                               class="form-control" 
                               name="nis" 
                               value="<?= old('nis', $siswa['nis'] ?? '') ?>" 
                               placeholder="Contoh: 2024001" 
                               required>
                    </div>
                    <div class="form-help">
                        <i class="fa-solid fa-circle-info"></i>
                        NIS harus unik dan tidak boleh duplikat
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-calendar-days"></i>
                        Tanggal Lahir 
                        <span class="required">*</span>
                    </label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-cake-candles input-icon"></i>
                        <input type="date" 
                               class="form-control" 
                               name="tanggal_lahir" 
                               value="<?= old('tanggal_lahir', $siswa['tanggal_lahir'] ?? '') ?>" 
                               required>
                    </div>
                    <div class="form-help">
                        <i class="fa-solid fa-key"></i>
                        Password otomatis = tanggal lahir (YYYY-MM-DD)
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-graduation-cap"></i>
                        Status Kelulusan 
                        <span class="required">*</span>
                    </label>
                    <select class="form-select" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="lulus" <?= (old('status', $siswa['status'] ?? '') == 'lulus') ? 'selected' : '' ?>>
                            ✅ Lulus
                        </option>
                        <option value="tidak_lulus" <?= (old('status', $siswa['status'] ?? '') == 'tidak_lulus') ? 'selected' : '' ?>>
                            ❌ Tidak Lulus
                        </option>
                        <option value="bersyarat" <?= (old('status', $siswa['status'] ?? '') == 'bersyarat') ? 'selected' : '' ?>>
                            ⚠️ Bersyarat
                        </option>
                    </select>
                </div>
            </div>
            
            <?php if (isset($siswa)): ?>
                <div class="info-box">
                    <div class="info-box-title">
                        <i class="fa-solid fa-circle-info"></i>
                        Informasi Penting
                    </div>
                    <p class="info-box-content">
                        Jika tanggal lahir diubah, password siswa akan otomatis berubah mengikuti tanggal lahir yang baru (format: YYYY-MM-DD).
                    </p>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <div class="info-box-title">
                        <i class="fa-solid fa-lightbulb"></i>
                        Tips
                    </div>
                    <p class="info-box-content">
                        • Password siswa akan otomatis diset sesuai tanggal lahir<br>
                        • Siswa dapat login menggunakan NIS dan password (tanggal lahir)<br>
                        • Pastikan data sudah benar sebelum menyimpan
                    </p>
                </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="<?= base_url('admin/siswa') ?>" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> 
                    <?= isset($siswa) ? 'Update Data' : 'Simpan Data' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>