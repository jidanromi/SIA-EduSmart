<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Cetak Raport Siswa</h2>
    <p>Pilih siswa untuk melihat atau mencetak raport.</p>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">NIS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Siswa</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($siswa as $s): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--primary);"><?= $s['nis'] ?></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--dark);"><?= $s['nama'] ?></td>
                <td style="padding: 1.2rem 2rem;"><span class="role-badge role-siswa"><?= $s['nama_kelas'] ?></span></td>
                <td style="padding: 1.2rem 2rem; text-align: center;">
                    <a href="<?= base_url('akademik/raport/print/'.$s['id']) ?>" target="_blank" class="btn btn-primary" style="background: #6366f1; padding: 0.5rem 1.2rem;">
                        <i class="fas fa-file-pdf"></i> Lihat Raport
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($siswa)): ?>
            <tr>
                <td colspan="4" style="padding: 4rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-user-graduate" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data siswa.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
