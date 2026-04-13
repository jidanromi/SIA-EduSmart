<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2><?= isset($pengumuman) ? 'Edit' : 'Tambah' ?> Pengumuman</h2>
    <p>Isi formulir di bawah untuk menerbitkan informasi baru.</p>
</div>

<div class="card" style="max-width: 800px;">
    <form action="<?= isset($pengumuman) ? base_url('pengumuman/update/'.$pengumuman['id']) : base_url('pengumuman/store') ?>" method="post">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Judul Pengumuman</label>
                <input type="text" name="judul" value="<?= $pengumuman['judul'] ?? '' ?>" required placeholder="Contoh: Libur Hari Raya" style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Tanggal Terbit</label>
                <input type="date" name="tanggal" value="<?= isset($pengumuman) ? date('Y-m-d', strtotime($pengumuman['created_at'])) : date('Y-m-d') ?>" required style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Isi Pengumuman</label>
            <textarea name="isi" required placeholder="Tuliskan detail pengumuman di sini..." style="width: 100%; min-height: 200px; padding: 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none; resize: vertical;"><?= $pengumuman['isi'] ?? '' ?></textarea>
        </div>

        <div style="margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; background: #fff1f2; padding: 1rem; border-radius: 12px; border: 1px solid #fecdd3;">
            <input type="checkbox" name="is_urgent" value="1" id="is_urgent" <?= (isset($pengumuman['is_urgent']) && $pengumuman['is_urgent']) ? 'checked' : '' ?> style="width: 18px; height: 18px; cursor: pointer;">
            <label for="is_urgent" style="font-weight: 700; color: #be123c; cursor: pointer;">Tandai sebagai Penting (Muncul sebagai Pop-up otomatis)</label>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="<?= base_url('pengumuman') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> <?= isset($pengumuman) ? 'Simpan Perubahan' : 'Terbitkan Sekarang' ?>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
