<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Tambah Guru Baru</h2>
    <p>Silahkan isi formulir di bawah untuk mendaftarkan guru baru.</p>
</div>

<div class="card" style="max-width: 800px;">
    <form action="<?= base_url('guru/store') ?>" method="post">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Nama Lengkap</label>
                <input type="text" name="nama" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">NIP</label>
            <input type="text" name="nip" class="form-control" value="<?= $nextNip ?>" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); background: #f8fafc; cursor: not-allowed; outline: none;" readonly required>
        </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Email</label>
                <input type="email" name="email" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Username</label>
                <input type="text" name="username" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Password</label>
                <input type="password" name="password" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Mata Pelajaran Utama</label>
                <select name="mapel_id" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;">
                    <option value="">-- Pilih Mapel --</option>
                    <?php foreach($mapel as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= $m['nama_mapel'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem; grid-column: span 2;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Alamat</label>
                <textarea name="alamat" rows="3" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;"></textarea>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <a href="<?= base_url('guru') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
