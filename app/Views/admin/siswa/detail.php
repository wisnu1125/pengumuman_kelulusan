<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    .detail-header {
        background: linear-gradient(135deg, #124170 0%, #406AAF 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px 16px 0 0;
        margin: -20px -20px 0 -20px;
    }

    .detail-header h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-table {
        margin: 0;
    }

    .info-table tr {
        border-bottom: 1px solid #f1f5f9;
    }

    .info-table tr:last-child {
        border-bottom: none;
    }

    .info-table th {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        padding: 14px 0;
        width: 35%;
    }

    .info-table td {
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
        padding: 14px 0;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .status-lulus {
        background: #d1fae5;
        color: #065f46;
    }

    .status-tidak-lulus {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-bersyarat {
        background: #fef3c7;
        color: #92400e;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .keterangan-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #406AAF;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.3s;
    }

    .keterangan-item:hover {
        background: #eef2ff;
        border-left-color: #124170;
        box-shadow: 0 2px 8px rgba(64, 106, 175, 0.1);
    }

    .keterangan-item p {
        font-size: 13px;
        color: #334155;
        line-height: 1.6;
        margin-bottom: 12px;
    }

    .keterangan-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .keterangan-meta small {
        font-size: 11px;
        color: #64748b;
    }

    .keterangan-actions {
        display: flex;
        gap: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.3;
    }

    .modal-header {
        background: linear-gradient(135deg, #124170 0%, #406AAF 100%);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .keterangan-group {
        position: relative;
    }

    .keterangan-group label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .keterangan-group textarea {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        transition: all 0.3s;
    }

    .keterangan-group textarea:focus {
        border-color: #406AAF;
        box-shadow: 0 0 0 4px rgba(64, 106, 175, 0.1);
    }

    .btn-hapus-field {
        border-radius: 0 8px 8px 0;
    }

    .btn-tambah-field {
        background: #f1f5f9;
        border: 2px dashed #cbd5e1;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .btn-tambah-field:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
        color: #475569;
    }

    @media (max-width: 768px) {
        .detail-header {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }

        .keterangan-meta {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="row">
    <!-- Data Siswa -->
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="detail-header">
                <h5>
                    <i class="fa-solid fa-user-circle"></i>
                    Detail Siswa
                </h5>
            </div>
            <div class="card-body">
                <table class="info-table table table-borderless">
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?= $siswa['nama'] ?></td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td><?= $siswa['nis'] ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td><?= date('d F Y', strtotime($siswa['tanggal_lahir'])) ?></td>
                    </tr>
                    <tr>
                        <th>Status Kelulusan</th>
                        <td>
                            <?php if ($siswa['status'] === 'lulus'): ?>
                                <span class="status-badge status-lulus">
                                    <i class="fa-solid fa-circle-check"></i> LULUS
                                </span>
                            <?php elseif ($siswa['status'] === 'tidak_lulus'): ?>
                                <span class="status-badge status-tidak-lulus">
                                    <i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS
                                </span>
                            <?php else: ?>
                                <span class="status-badge status-bersyarat">
                                    <i class="fa-solid fa-circle-exclamation"></i> BERSYARAT
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
                
                <div class="action-buttons">
                    <a href="<?= base_url('admin/siswa') ?>" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <a href="<?= base_url('admin/siswa/edit/' . $siswa['id']) ?>" class="btn btn-warning">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="<?= base_url('admin/siswa/delete/' . $siswa['id']) ?>" 
                       class="btn btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Keterangan -->
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fa-solid fa-comments"></i> 
                    Keterangan Kelulusan
                </span>
                <button type="button" 
                        class="btn btn-success btn-sm" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalTambahKeterangan">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </div>
            <div class="card-body">
                <?php if (!empty($keterangan_list)): ?>
                    <?php foreach ($keterangan_list as $index => $ket): ?>
                        <div class="keterangan-item">
                            <p><?= nl2br(esc($ket['isi_keterangan'])) ?></p>
                            <div class="keterangan-meta">
                                <small>
                                    <i class="fa-solid fa-clock"></i> 
                                    <?= date('d M Y, H:i', strtotime($ket['created_at'])) ?> WIB
                                </small>
                                <div class="keterangan-actions">
                                    <a href="<?= base_url('admin/keterangan/edit/' . $ket['id']) ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= base_url('admin/keterangan/delete/' . $ket['id']) ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus keterangan ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-comment-slash"></i>
                        <p>Belum ada keterangan untuk siswa ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Keterangan -->
<div class="modal fade" id="modalTambahKeterangan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-plus-circle"></i> 
                    Tambah Keterangan Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/keterangan/create/' . $siswa['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div id="keterangan-container">
                        <div class="mb-3 keterangan-group">
                            <label class="form-label">Keterangan 1</label>
                            <textarea class="form-control" 
                                      name="isi_keterangan[]" 
                                      rows="4" 
                                      placeholder="Masukkan keterangan..."
                                      required></textarea>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-tambah-field w-100" id="btnTambahField">
                        <i class="fa-solid fa-plus"></i> Tambah Keterangan Lain
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    let keteranganCount = 1;
    
    $('#btnTambahField').click(function() {
        keteranganCount++;
        const newField = `
            <div class="mb-3 keterangan-group">
                <label class="form-label">Keterangan ${keteranganCount}</label>
                <div class="input-group">
                    <textarea class="form-control" 
                              name="isi_keterangan[]" 
                              rows="4"
                              placeholder="Masukkan keterangan..."></textarea>
                    <button type="button" class="btn btn-danger btn-hapus-field">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#keterangan-container').append(newField);
    });
    
    $(document).on('click', '.btn-hapus-field', function() {
        $(this).closest('.keterangan-group').remove();
        keteranganCount--;
        
        // Re-number labels
        $('.keterangan-group').each(function(index) {
            $(this).find('label').text('Keterangan ' + (index + 1));
        });
    });
});
</script>
<?= $this->endSection() ?>