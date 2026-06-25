<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    /* Styling khusus halaman Dashboard */
    .dashboard-header {
        margin-bottom: 25px;
    }
    
    .dashboard-header h4 {
        color: var(--primary-dark);
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 5px;
    }
    
    .dashboard-header p {
        color: var(--text-grey);
        font-size: 14px;
        font-weight: 500;
    }

    /* Penyesuaian isi Stats Card agar lebih rapi */
    .stats-card .card-body {
        position: relative;
        z-index: 1; /* Agar teks berada di atas icon background bawaan template */
    }
    
    .stats-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-grey);
        margin-bottom: 10px;
    }
    
    .stats-number {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-dark);
        line-height: 1;
        margin-bottom: 5px;
    }

    /* Quick Action Cards - Bento Style */
    .action-box {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 30px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }

    .action-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(18, 65, 112, 0.08);
        border-color: var(--primary-soft);
    }

    .action-icon {
        width: 65px; 
        height: 65px;
        border-radius: 18px;
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 28px; 
        margin-bottom: 20px;
        transition: transform 0.4s ease;
    }

    .action-box:hover .action-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .action-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
        transition: color 0.3s;
    }

    .action-box:hover .action-title {
        color: var(--primary);
    }

    .action-desc {
        font-size: 12px;
        color: var(--text-grey);
        font-weight: 500;
        margin: 0;
    }

    /* Specific colors for action icons */
    .icon-blue { background: rgba(64,106,175,0.1); color: var(--primary); }
    .icon-green { background: rgba(16,185,129,0.1); color: var(--success); }
    .icon-cyan { background: rgba(59,130,246,0.1); color: var(--info); }
    .icon-orange { background: rgba(245,158,11,0.1); color: var(--warning); }
    .icon-purple { background: rgba(139,92,246,0.1); color: #8b5cf6; }
</style>

<div class="dashboard-header">
    <h4>Ringkasan Sistem</h4>
    <p>Pantau data kelulusan siswa secara real-time.</p>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
        <div class="card stats-card total h-100">
            <div class="card-body">
                <div class="stats-title">Total Siswa</div>
                <div class="stats-number"><?= $total_siswa ?? 0 ?></div>
                <small class="text-muted fw-semibold" style="font-size: 12px;"><i class="fas fa-users me-1"></i> Terdaftar di sistem</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
        <div class="card stats-card lulus h-100">
            <div class="card-body">
                <div class="stats-title">Lulus</div>
                <div class="stats-number text-success"><?= $total_lulus ?? 0 ?></div>
                <small class="text-success fw-semibold" style="font-size: 12px;"><i class="fas fa-check-circle me-1"></i> Memenuhi kriteria</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4 mb-md-0">
        <div class="card stats-card tidak-lulus h-100">
            <div class="card-body">
                <div class="stats-title">Tidak Lulus</div>
                <div class="stats-number text-danger"><?= $total_tidak_lulus ?? 0 ?></div>
                <small class="text-danger fw-semibold" style="font-size: 12px;"><i class="fas fa-times-circle me-1"></i> Belum memenuhi</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card bersyarat h-100">
            <div class="card-body">
                <div class="stats-title">Bersyarat</div>
                <div class="stats-number text-warning"><?= $total_bersyarat ?? 0 ?></div>
                <small class="text-warning fw-semibold" style="font-size: 12px;"><i class="fas fa-exclamation-triangle me-1"></i> Perlu penyesuaian</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                <h6 class="fw-bold text-primary-dark mb-0" style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">
                    <i class="fas fa-bolt text-warning me-2"></i> Akses Cepat
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 text-center">
                    
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= base_url('admin/siswa') ?>" class="action-box">
                            <div class="action-icon icon-blue">
                                <i class="fas fa-users-viewfinder"></i>
                            </div>
                            <h5 class="action-title">Data Siswa</h5>
                            <p class="action-desc">Kelola & lihat daftar siswa</p>
                        </a>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= base_url('admin/siswa/create') ?>" class="action-box">
                            <div class="action-icon icon-green">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h5 class="action-title">Tambah Siswa</h5>
                            <p class="action-desc">Input data siswa manual</p>
                        </a>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= base_url('admin/excel/import') ?>" class="action-box">
                            <div class="action-icon icon-cyan">
                                <i class="fas fa-file-import"></i>
                            </div>
                            <h5 class="action-title">Import Excel</h5>
                            <p class="action-desc">Upload data secara massal</p>
                        </a>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= base_url('admin/pengaturan') ?>" class="action-box">
                            <div class="action-icon icon-purple">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5 class="action-title">Jadwal Pengumuman</h5>
                            <p class="action-desc">Atur waktu akses pengumuman</p>
                        </a>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= base_url('admin/excel/template') ?>" class="action-box">
                            <div class="action-icon icon-orange">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <h5 class="action-title">Unduh Template</h5>
                            <p class="action-desc">Format standar Excel sistem</p>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>