<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Mata Pelajaran</h2>
        <p>Manajemen kurikulum EduSmart</p>
    </div>
    <?php if(session()->get('role') == 'admin'): ?>
    <a href="<?= base_url('akademik/mapel/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Mapel
    </a>
    <?php endif; ?>
</div>

<div class="card" style="padding: 0; overflow: hidden; max-width: 600px;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">No</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Mata Pelajaran</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach($mapel as $m): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; color: var(--text-muted);"><?= $i++ ?></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--dark);"><?= $m['nama_mapel'] ?></td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('akademik/mapel/delete/'.$m['id']) ?>" 
                           class="btn-delete"
                           style="background: #fee2e2; color: #ef4444; padding: 8px; border-radius: 8px; text-decoration: none;">
                           <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
