<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-title {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        margin-bottom: 20px;
    }

    .search-input {
        width: 100%;
        max-width: 400px;
        padding: 10px 40px 10px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        transition: all 0.3s;
    }

    .search-input:focus {
        outline: none;
        border-color: #406AAF;
        box-shadow: 0 0 0 4px rgba(64, 106, 175, 0.1);
    }

    .search-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .table-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 16px 20px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-title {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .table-count {
        background: #406AAF;
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
    }

    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        padding: 14px 16px;
        border-bottom: 2px solid #e2e8f0;
    }

    .custom-table tbody td {
        font-size: 13px;
        color: #334155;
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: all 0.2s;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .nis-cell {
        font-weight: 600;
        color: #406AAF;
        font-family: 'Courier New', monospace;
    }

    .nama-cell {
        font-weight: 600;
        color: #1e293b;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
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
        gap: 6px;
        justify-content: center;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.3;
    }

    .empty-state p {
        font-size: 14px;
        margin: 0;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
            justify-content: center;
        }

        .search-input {
            max-width: 100%;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            min-width: 800px;
        }
    }
</style>

<div class="page-header">
    <h4 class="page-title">
        <i class="fa-solid fa-users"></i>
        Daftar Siswa
    </h4>
    <div class="header-actions">
        <a href="<?= base_url('admin/excel/template') ?>" class="btn btn-warning btn-sm">
            <i class="fa-solid fa-download"></i> Template
        </a>
        <a href="<?= base_url('admin/excel/import') ?>" class="btn btn-info btn-sm">
            <i class="fa-solid fa-file-excel"></i> Import
        </a>
        <a href="<?= base_url('admin/siswa/create') ?>" class="btn btn-success btn-sm">
            <i class="fa-solid fa-plus"></i> Tambah Siswa
        </a>
    </div>
</div>

<div class="search-box">
    <input type="text" 
           class="search-input" 
           id="searchInput" 
           placeholder="Cari NIS, Nama, atau Status...">
    <i class="fa-solid fa-search search-icon"></i>
</div>

<div class="table-card">
    <div class="table-header">
        <div class="table-title">
            <i class="fa-solid fa-table"></i>
            Data Siswa
        </div>
        <span class="table-count" id="tableCount">
            <?= count($siswa_list ?? []) ?> Siswa
        </span>
    </div>

    <div class="table-responsive">
        <table class="custom-table" id="siswaTable">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIS</th>
                    <th width="25%">Nama</th>
                    <th width="15%">Tanggal Lahir</th>
                    <th width="15%">Status</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (!empty($siswa_list)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($siswa_list as $siswa): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="nis-cell"><?= $siswa['nis'] ?></td>
                            <td class="nama-cell"><?= $siswa['nama'] ?></td>
                            <td><?= date('d/m/Y', strtotime($siswa['tanggal_lahir'])) ?></td>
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
                            <td>
                                <div class="action-buttons">
                                    <a href="<?= base_url('admin/siswa/detail/' . $siswa['id']) ?>" 
                                       class="btn btn-info btn-sm btn-action" 
                                       title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('admin/siswa/edit/' . $siswa['id']) ?>" 
                                       class="btn btn-warning btn-sm btn-action" 
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= base_url('admin/siswa/delete/' . $siswa['id']) ?>" 
                                       class="btn btn-danger btn-sm btn-action" 
                                       title="Hapus" 
                                       onclick="return confirm('Yakin ingin menghapus siswa <?= $siswa['nama'] ?>?\n\nSemua keterangan akan ikut terhapus!')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="emptyRow">
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-users-slash"></i>
                                <p>Belum ada data siswa</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    const searchInput = $('#searchInput');
    const tableBody = $('#tableBody');
    const tableCount = $('#tableCount');
    const allRows = tableBody.find('tr:not(#emptyRow)');
    
    searchInput.on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase().trim();
        let visibleCount = 0;
        
        if (searchTerm === '') {
            allRows.show();
            visibleCount = allRows.length;
        } else {
            allRows.each(function() {
                const nis = $(this).find('.nis-cell').text().toLowerCase();
                const nama = $(this).find('.nama-cell').text().toLowerCase();
                const status = $(this).find('.status-badge').text().toLowerCase();
                
                const isMatch = nis.includes(searchTerm) || 
                               nama.includes(searchTerm) || 
                               status.includes(searchTerm);
                
                if (isMatch) {
                    $(this).show();
                    visibleCount++;
                } else {
                    $(this).hide();
                }
            });
        }
        
        tableCount.text(visibleCount + ' Siswa');
        
        // Show/hide empty state
        if (visibleCount === 0 && searchTerm !== '') {
            if ($('#noResultRow').length === 0) {
                tableBody.append(`
                    <tr id="noResultRow">
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-search"></i>
                                <p>Tidak ada hasil untuk "${searchTerm}"</p>
                            </div>
                        </td>
                    </tr>
                `);
            }
        } else {
            $('#noResultRow').remove();
        }
    });
});
</script>
<?= $this->endSection() ?>