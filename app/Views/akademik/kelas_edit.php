<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Edit Data Kelas</h2>
    <p>Perbarui informasi kelas <?= $kelas['nama_kelas'] ?></p>
</div>

<div class="card" style="max-width: 500px;">
    <form action="<?= base_url('akademik/kelas/update/'.$kelas['id']) ?>" method="post">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Nama Kelas</label>
            <input type="text" name="nama_kelas" value="<?= $kelas['nama_kelas'] ?>" class="form-control" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Wali Kelas</label>
            <select name="wali_guru_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; background: white;">
                <option value="">-- Pilih Wali Kelas (Opsional) --</option>
                <?php foreach($guru as $g): ?>
                <option value="<?= $g['id'] ?>" <?= $g['id'] == $kelas['wali_guru_id'] ? 'selected' : '' ?>><?= $g['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('akademik/kelas') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
