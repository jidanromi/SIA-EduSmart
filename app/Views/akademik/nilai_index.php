<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Input Nilai Siswa</h2>
        <p>Manajemen capaian akademik siswa</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <a href="<?= base_url('akademik/nilai/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Nilai
    </a>
    <?php endif; ?>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Siswa</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Mapel</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Tugas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">UTS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">UAS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($nilai as $n): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; font-weight: 600;"><?= $n['nama_siswa'] ?></td>
                <td style="padding: 1.2rem 2rem;"><?= $n['nama_mapel'] ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['tugas'], 1) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['uts'], 1) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['uas'], 1) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;">
                    <span class="role-badge <?= $n['nilai_akhir'] >= 75 ? 'role-siswa' : 'role-admin' ?>" style="font-weight: 700;">
                        <?= number_format($n['nilai_akhir'], 1) ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($nilai)): ?>
            <tr>
                <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-graduation-cap" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data nilai yang diinput.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
