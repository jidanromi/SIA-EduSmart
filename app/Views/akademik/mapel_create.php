<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Tambah Mata Pelajaran</h2>
    <p>Masukkan nama mata pelajaran baru ke dalam sistem.</p>
</div>

<div class="card" style="max-width: 500px;">
    <form action="<?= base_url('akademik/mapel/store') ?>" method="post">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Biologi" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('akademik/mapel') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Mapel</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
