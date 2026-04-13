<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Manajemen Pengumuman</h2>
        <p>Kelola informasi dan berita untuk seluruh warga sekolah</p>
    </div>
    <a href="<?= base_url('pengumuman/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Pengumuman
    </a>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Tanggal</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Judul</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Isi Singkat</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pengumuman as $p): ?>
            <tr style="border-bottom: 1px solid var(--border);">
                <td style="padding: 1.2rem 2rem; white-space: nowrap;"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600;"><?= $p['judul'] ?></td>
                <td style="padding: 1.2rem 2rem; color: var(--text-muted); font-size: 0.9rem;">
                    <?= strlen($p['isi']) > 100 ? substr($p['isi'], 0, 100) . '...' : $p['isi'] ?>
                </td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('pengumuman/edit/'.$p['id']) ?>" style="background: #e0f2fe; color: #0ea5e9; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('pengumuman/delete/'.$p['id']) ?>" class="btn-delete" style="background: #fee2e2; color: #ef4444; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($pengumuman)): ?>
            <tr>
                <td colspan="4" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-bullhorn" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada pengumuman.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
