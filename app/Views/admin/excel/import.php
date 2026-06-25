<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    .import-header {
        background: linear-gradient(135deg, #124170 0%, #406AAF 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px 16px 0 0;
        margin: -20px -20px 25px -20px;
    }

    .import-header h5 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .step-box {
        background: #f8fafc;
        border-left: 4px solid #406AAF;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #406AAF;
        color: white;
        border-radius: 50%;
        font-weight: 700;
        font-size: 14px;
        margin-right: 12px;
    }

    .step-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .step-desc {
        font-size: 13px;
        color: #64748b;
        margin: 0;
        line-height: 1.6;
    }

    .upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        background: #f8fafc;
        transition: all 0.3s;
    }

    .upload-area:hover {
        border-color: #406AAF;
        background: #eef2ff;
    }

    .upload-icon {
        font-size: 48px;
        color: #94a3b8;
        margin-bottom: 15px;
    }

    .upload-area:hover .upload-icon {
        color: #406AAF;
    }

    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #dbeafe;
        color: #1e40af;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        margin: 5px;
    }

    .warning-box {
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .warning-box h6 {
        color: #92400e;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .warning-box ul {
        margin: 0;
        padding-left: 20px;
    }

    .warning-box li {
        color: #92400e;
        font-size: 12px;
        margin-bottom: 5px;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body p-0">
                
                <!-- Header -->
                <div class="import-header">
                    <h5>
                        <i class="fas fa-file-excel"></i>
                        Import Data Siswa dari Excel
                    </h5>
                </div>

                <div class="px-4">
                    <!-- Step 1: Download Template -->
                    <div class="step-box">
                        <div class="step-title">
                            <span class="step-number">1</span>
                            Download Template Excel
                        </div>
                        <p class="step-desc ms-5">
                            Gunakan template resmi untuk memastikan format data sesuai dengan sistem
                        </p>
                        <div class="ms-5 mt-3">
                            <a href="<?= base_url('admin/excel/template') ?>" class="btn btn-warning">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                    </div>

                    <!-- Step 2: Format Data -->
                    <div class="step-box">
                        <div class="step-title">
                            <span class="step-number">2</span>
                            Format Kolom Excel
                        </div>
                        <div class="ms-5">
                            <div class="info-badge"><i class="fas fa-user"></i> nama</div>
                            <div class="info-badge"><i class="fas fa-id-card"></i> nis</div>
                            <div class="info-badge"><i class="fas fa-calendar"></i> tanggal_lahir</div>
                            <div class="info-badge"><i class="fas fa-check-circle"></i> status</div>
                            <div class="info-badge"><i class="fas fa-comment"></i> keterangan_1</div>
                            <div class="info-badge"><i class="fas fa-comment"></i> keterangan_2</div>
                            <div class="info-badge"><i class="fas fa-comment"></i> keterangan_3</div>
                        </div>
                        <p class="step-desc ms-5 mt-3 mb-0">
                            <strong>Catatan:</strong> Tanggal format DD/MM/YYYY (contoh: 15/06/2005) • Status: lulus, tidak_lulus, atau bersyarat
                        </p>
                    </div>

                    <!-- Step 3: Upload -->
                    <div class="step-box mb-4">
                        <div class="step-title">
                            <span class="step-number">3</span>
                            Upload File Excel
                        </div>
                        
                        <form action="<?= base_url('admin/excel/import/process') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="upload-area ms-5 mt-3">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <h6 class="mb-2">Pilih File Excel</h6>
                                <input type="file" class="form-control" name="excel_file" accept=".xlsx,.xls" required>
                                <small class="text-muted d-block mt-2">Format: .xlsx atau .xls • Maksimal 2MB</small>
                            </div>

                            <!-- Warning Box -->
                            <div class="warning-box ms-5 mt-3">
                                <h6><i class="fas fa-exclamation-triangle"></i> Perhatian</h6>
                                <ul class="mb-0">
                                    <li>NIS yang sudah terdaftar akan dilewati</li>
                                    <li>Password otomatis menggunakan tanggal lahir</li>
                                    <li>Periksa kembali format tanggal sebelum upload</li>
                                </ul>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between ms-5 mt-4">
                                <a href="<?= base_url('admin/siswa') ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload & Import
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>