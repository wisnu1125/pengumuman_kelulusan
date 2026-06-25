<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 15px;
    }

    .status-badge.aktif {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.nonaktif {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge.terjadwal {
        background: #dbeafe;
        color: #1e40af;
    }

    .header-card {
        background: linear-gradient(135deg, #124170 0%, #406AAF 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 30px;
        box-shadow: 0 4px 20px rgba(18, 65, 112, 0.2);
    }

    .header-card h2 {
        font-size: 24px;
        margin-bottom: 8px;
        font-weight: 800;
    }

    .header-card p {
        opacity: 0.9;
        font-size: 14px;
    }

    .radio-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 15px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s;
        flex: 1;
        min-width: 200px;
        background: white;
    }

    .radio-option:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .radio-option input[type="radio"] {
        width: 20px;
        height: 20px;
        accent-color: #406AAF;
        cursor: pointer;
    }

    .radio-option.active {
        border-color: #406AAF;
        background: #eef2ff;
        box-shadow: 0 4px 15px rgba(64, 106, 175, 0.15);
    }

    .radio-option strong {
        display: block;
        font-size: 14px;
        margin-bottom: 3px;
        color: #1e293b;
    }

    .radio-option small {
        display: block;
        font-size: 12px;
        color: #64748b;
    }

    .datetime-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .form-label i {
        margin-right: 6px;
        color: #406AAF;
    }

    .form-label .required {
        color: #dc2626;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #406AAF;
        box-shadow: 0 0 0 4px rgba(64, 106, 175, 0.1);
    }

    .help-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 6px;
    }

    .preview-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        padding: 20px;
        margin-top: 15px;
    }

    .preview-box h4 {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 10px;
    }

    .preview-box p {
        font-size: 13px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 0;
    }

    #jadwalInputs {
        display: none;
    }

    #jadwalInputs.show {
        display: block;
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn-action-group {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }

    @media (max-width: 768px) {
        .datetime-group {
            grid-template-columns: 1fr;
        }

        .radio-group {
            flex-direction: column;
        }

        .radio-option {
            min-width: 100%;
        }

        .btn-action-group {
            flex-direction: column;
        }

        .btn-action-group .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<!-- Header Card -->
<div class="header-card">
    <h2><i class="fa-solid fa-clock"></i> <?= $title ?></h2>
    <p>Atur kapan siswa dapat mengakses halaman pengumuman kelulusan</p>
    
    <?php 
    $statusClass = $pengaturan['pengumuman_status'] ?? 'nonaktif';
    $statusText = [
        'aktif' => 'Pengumuman Aktif Selamanya',
        'nonaktif' => 'Pengumuman Dinonaktifkan',
        'terjadwal' => 'Pengumuman Terjadwal'
    ];
    ?>
    <div class="status-badge <?= $statusClass ?>">
        <i class="fa-solid fa-circle"></i>
        <?= $statusText[$statusClass] ?? 'Status Tidak Diketahui' ?>
    </div>
</div>

<!-- Status Akses Saat Ini -->
<div class="card">
    <div class="card-header">
        <i class="fa-solid fa-info-circle"></i>
        Status Akses Saat Ini
    </div>
    <div class="card-body">
        <?php if ($akses['accessible']): ?>
            <div class="alert alert-success" role="alert" style="background: #ecfdf5; border-left: 4px solid #059669; color: #064e3b;">
                <i class="fas fa-circle-check"></i>
                <div>
                    <strong>Pengumuman Dapat Diakses</strong><br>
                    <small>Siswa dapat login dan melihat hasil kelulusan mereka</small>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert" style="background: #fef2f2; border-left: 4px solid #dc2626; color: #7f1d1d;">
                <i class="fas fa-lock"></i>
                <div>
                    <strong>Pengumuman Tidak Dapat Diakses</strong><br>
                    <small><?= $akses['message'] ?? 'Silakan atur jadwal di bawah ini' ?></small>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($akses['status'] === 'terjadwal_aktif' || $akses['status'] === 'belum_dimulai'): ?>
            <div class="preview-box">
                <h4>📅 Jadwal yang Aktif:</h4>
                <p>
                    <strong>Mulai:</strong> <?= date('d F Y, H:i', strtotime($akses['mulai'])) ?> WIB<br>
                    <strong>Selesai:</strong> <?= date('d F Y, H:i', strtotime($akses['selesai'])) ?> WIB
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Form Pengaturan -->
<form action="<?= base_url('admin/pengaturan/update') ?>" method="POST">
    <?= csrf_field() ?>
    
    <!-- Status Pengumuman -->
    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-toggle-on"></i>
            Status Pengumuman
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Pilih Mode Akses <span class="required">*</span></label>
                <div class="radio-group">
                    <label class="radio-option <?= ($pengaturan['pengumuman_status'] ?? '') === 'aktif' ? 'active' : '' ?>">
                        <input type="radio" 
                               name="pengumuman_status" 
                               value="aktif" 
                               <?= ($pengaturan['pengumuman_status'] ?? '') === 'aktif' ? 'checked' : '' ?>>
                        <div>
                            <strong>✅ Aktif Selamanya</strong>
                            <small>Dapat diakses kapan saja</small>
                        </div>
                    </label>

                    <label class="radio-option <?= ($pengaturan['pengumuman_status'] ?? 'nonaktif') === 'nonaktif' ? 'active' : '' ?>">
                        <input type="radio" 
                               name="pengumuman_status" 
                               value="nonaktif" 
                               <?= ($pengaturan['pengumuman_status'] ?? 'nonaktif') === 'nonaktif' ? 'checked' : '' ?>>
                        <div>
                            <strong>❌ Nonaktif</strong>
                            <small>Tidak dapat diakses</small>
                        </div>
                    </label>

                    <label class="radio-option <?= ($pengaturan['pengumuman_status'] ?? '') === 'terjadwal' ? 'active' : '' ?>">
                        <input type="radio" 
                               name="pengumuman_status" 
                               value="terjadwal" 
                               <?= ($pengaturan['pengumuman_status'] ?? '') === 'terjadwal' ? 'checked' : '' ?>>
                        <div>
                            <strong>🕐 Terjadwal</strong>
                            <small>Atur tanggal mulai & selesai</small>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Jadwal Input (tampil jika terjadwal) -->
            <div id="jadwalInputs" class="<?= ($pengaturan['pengumuman_status'] ?? '') === 'terjadwal' ? 'show' : '' ?>">
                <div class="datetime-group">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-calendar-plus"></i>
                            Tanggal & Waktu Mulai <span class="required">*</span>
                        </label>
                        <input type="datetime-local" 
                               class="form-control" 
                               id="pengumuman_mulai"
                               name="pengumuman_mulai" 
                               value="<?= isset($pengaturan['pengumuman_mulai']) ? date('Y-m-d\TH:i', strtotime($pengaturan['pengumuman_mulai'])) : '' ?>">
                        <div class="help-text">Pengumuman dapat diakses mulai waktu ini</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            Tanggal & Waktu Selesai <span class="required">*</span>
                        </label>
                        <input type="datetime-local" 
                               class="form-control" 
                               id="pengumuman_selesai"
                               name="pengumuman_selesai" 
                               value="<?= isset($pengaturan['pengumuman_selesai']) ? date('Y-m-d\TH:i', strtotime($pengaturan['pengumuman_selesai'])) : '' ?>">
                        <div class="help-text">Pengumuman tidak dapat diakses setelah waktu ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pesan Custom -->
    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-message"></i>
            Pesan Custom
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-heading"></i>
                    Judul Halaman
                </label>
                <input type="text" 
                       class="form-control" 
                       name="pengumuman_judul" 
                       value="<?= $pengaturan['pengumuman_judul'] ?? 'Pengumuman Kelulusan' ?>"
                       placeholder="Contoh: Pengumuman Kelulusan 2024">
                <div class="help-text">Judul yang ditampilkan di halaman login siswa</div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-hourglass-half"></i>
                    Pesan Saat Pengumuman Belum Aktif
                </label>
                <textarea class="form-control" 
                          name="pengumuman_pesan_belum_aktif" 
                          rows="3"
                          placeholder="Contoh: Pengumuman belum dapat diakses. Silakan tunggu hingga waktu yang ditentukan."><?= $pengaturan['pengumuman_pesan_belum_aktif'] ?? '' ?></textarea>
                <div class="help-text">Ditampilkan saat pengumuman belum dimulai</div>
            </div>

            <div class="form-group mb-0">
                <label class="form-label">
                    <i class="fa-solid fa-lock"></i>
                    Pesan Saat Pengumuman Sudah Berakhir
                </label>
                <textarea class="form-control" 
                          name="pengumuman_pesan_sudah_berakhir" 
                          rows="3"
                          placeholder="Contoh: Pengumuman sudah ditutup. Silakan hubungi Tata Usaha untuk informasi lebih lanjut."><?= $pengaturan['pengumuman_pesan_sudah_berakhir'] ?? '' ?></textarea>
                <div class="help-text">Ditampilkan saat pengumuman sudah ditutup</div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="btn-action-group">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-save"></i>
            Simpan Pengaturan
        </button>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle Jadwal Inputs
    const radioButtons = document.querySelectorAll('input[name="pengumuman_status"]');
    const jadwalInputs = document.getElementById('jadwalInputs');
    const radioOptions = document.querySelectorAll('.radio-option');

    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            // Update active class
            radioOptions.forEach(opt => opt.classList.remove('active'));
            this.closest('.radio-option').classList.add('active');

            // Toggle jadwal inputs
            if (this.value === 'terjadwal') {
                jadwalInputs.classList.add('show');
            } else {
                jadwalInputs.classList.remove('show');
            }
        });
    });

    // Auto-set tanggal hari ini saat input datetime diklik (jika masih kosong)
    const inputMulai = document.getElementById('pengumuman_mulai');
    const inputSelesai = document.getElementById('pengumuman_selesai');

    // Fungsi untuk mendapatkan datetime hari ini dalam format datetime-local
    function getTodayDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    // Fungsi untuk menambah jam ke datetime
    function addHours(datetimeStr, hours) {
        const date = new Date(datetimeStr);
        date.setHours(date.getHours() + hours);
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hoursFormatted = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hoursFormatted}:${minutes}`;
    }

    // Set tanggal hari ini saat input mulai diklik (jika kosong)
    inputMulai.addEventListener('focus', function() {
        if (!this.value) {
            this.value = getTodayDateTime();
            
            // Auto-set tanggal selesai juga (1 jam setelah mulai)
            if (!inputSelesai.value) {
                inputSelesai.value = addHours(this.value, 1);
            }
        }
    });

    // Set tanggal hari ini saat input selesai diklik (jika kosong)
    inputSelesai.addEventListener('focus', function() {
        if (!this.value) {
            // Jika input mulai ada value, tambah 1 jam dari mulai
            if (inputMulai.value) {
                this.value = addHours(inputMulai.value, 1);
            } else {
                // Jika input mulai kosong, set 1 jam dari sekarang
                const now = getTodayDateTime();
                this.value = addHours(now, 1);
            }
        }
    });

    // Validasi: Tanggal selesai harus lebih besar dari tanggal mulai
    inputSelesai.addEventListener('change', function() {
        if (inputMulai.value && this.value) {
            const mulai = new Date(inputMulai.value);
            const selesai = new Date(this.value);
            
            if (selesai <= mulai) {
                alert('Tanggal selesai harus lebih besar dari tanggal mulai!');
                this.value = addHours(inputMulai.value, 1);
            }
        }
    });

    // Update tanggal selesai saat tanggal mulai berubah
    inputMulai.addEventListener('change', function() {
        if (inputSelesai.value) {
            const mulai = new Date(this.value);
            const selesai = new Date(inputSelesai.value);
            
            // Jika selesai lebih kecil atau sama dengan mulai, auto-adjust
            if (selesai <= mulai) {
                inputSelesai.value = addHours(this.value, 1);
            }
        }
    });

    // Set min attribute untuk input selesai berdasarkan input mulai
    inputMulai.addEventListener('input', function() {
        if (this.value) {
            inputSelesai.setAttribute('min', this.value);
        }
    });

    // Set min attribute saat halaman load (jika sudah ada value)
    if (inputMulai.value) {
        inputSelesai.setAttribute('min', inputMulai.value);
    }
</script>
<?= $this->endSection() ?>