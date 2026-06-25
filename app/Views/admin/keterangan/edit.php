<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Keterangan
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/keterangan/update/' . $keterangan['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <input type="text" class="form-control" value="<?= $keterangan['nama'] ?? '' ?> (<?= $keterangan['nis'] ?? '' ?>)" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Isi Keterangan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="isi_keterangan" rows="5" required><?= old('isi_keterangan', $keterangan['isi_keterangan'] ?? '') ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('admin/siswa/detail/' . ($keterangan['siswa_id'] ?? '')) ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>