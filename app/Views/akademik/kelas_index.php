<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Data Kelas</h2>
        <p>Daftar kelas dan wali kelas EduSmart</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <a href="<?= base_url('akademik/kelas/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kelas
    </a>
    <?php endif; ?>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">No</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Wali Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach($kelas as $k): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; color: var(--text-muted);"><?= $i++ ?></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--dark);"><?= $k['nama_kelas'] ?></td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-user-tie" style="color: var(--primary);"></i>
                        <span style="<?= !$k['nama_guru'] ? 'color: var(--text-muted); font-style: italic;' : 'color: var(--dark); font-weight: 500;' ?>">
                            <?= $k['nama_guru'] ?: 'Belum ditentukan' ?>
                        </span>
                    </div>
                </td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('akademik/kelas/edit/'.$k['id']) ?>" style="background: #e0f2fe; color: #0ea5e9; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('akademik/kelas/delete/'.$k['id']) ?>" 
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
