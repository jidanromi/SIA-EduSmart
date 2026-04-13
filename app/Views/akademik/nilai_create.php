<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Tambah Nilai Siswa</h2>
    <p>Masukkan nilai tugas, UTS, dan UAS untuk menghitung nilai akhir.</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="<?= base_url('akademik/nilai/store') ?>" method="post">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Nama Siswa</label>
            <select name="siswa_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
                <option value="">-- Pilih Siswa --</option>
                <?php foreach($siswa as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Mata Pelajaran</label>
            <select name="mapel_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
                <option value="">-- Pilih Mapel --</option>
                <?php foreach($mapel as $m): ?>
                <option value="<?= $m['id'] ?>"><?= $m['nama_mapel'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Tugas</label>
                <input type="number" name="tugas" min="0" max="100" step="0.1" value="0" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">UTS</label>
                <input type="number" name="uts" min="0" max="100" step="0.1" value="0" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">UAS</label>
                <input type="number" name="uas" min="0" max="100" step="0.1" value="0" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('akademik/nilai') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Nilai</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
