<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Edit Guru</h2>
    <p>Perbarui informasi guru <?= $guru['nama'] ?></p>
</div>

<div class="card">
    <form action="<?= base_url('guru/update/'.$guru['id']) ?>" method="post">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $guru['nama'] ?>" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">NIP</label>
                    <input type="text" name="nip" value="<?= $guru['nip'] ?>" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); background: #f8fafc; outline: none;" readonly>
                </div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Alamat</label>
                    <textarea name="alamat" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none; height: 100px; resize: none;"><?= $guru['alamat'] ?></textarea>
                </div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Mata Pelajaran Utama</label>
                    <select name="mapel_id" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;">
                        <option value="">-- Pilih Mapel --</option>
                        <?php foreach($mapel as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= $guru['mapel_id'] == $m['id'] ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Username</label>
                    <input type="text" name="username" value="<?= $guru['username'] ?>" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Email</label>
                    <input type="email" name="email" value="<?= $guru['email'] ?>" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;" required>
                </div>
                <div class="form-group" style="margin-bottom: 1.2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; color: var(--text-muted);">Ganti Password (Opsional)</label>
                    <input type="text" name="password" placeholder="Isi jika ingin ubah password" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 1px solid var(--border); outline: none;">
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">Biarkan kosong jika tidak ingin mengubah password.</p>
                </div>
            </div>
        </div>
        <div style="margin-top: 2rem; display: flex; gap: 10px;">
            <a href="<?= base_url('guru') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
