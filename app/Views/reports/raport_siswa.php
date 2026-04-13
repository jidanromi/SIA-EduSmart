<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Raport Siswa</h2>
        <p>Hasil capaian belajar semester ini</p>
    </div>
    <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Cetak Raport</button>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 5px 0; color: var(--text-muted); width: 120px;">Nama Siswa</td>
                    <td style="padding: 5px 0; font-weight: 600;">: <?= $siswa['nama'] ?></td>
                </tr>
                <tr>
                    <td style="padding: 5px 0; color: var(--text-muted);">NIS</td>
                    <td style="padding: 5px 0; font-weight: 600;">: <?= $siswa['nis'] ?></td>
                </tr>
            </table>
        </div>
        <div style="text-align: right;">
            <p style="color: var(--text-muted); font-size: 0.9rem;">Semester: Ganjil 2026/2027</p>
        </div>
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">No</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Mata Pelajaran</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Tugas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">UTS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">UAS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach($nilai as $n): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;">
                <td style="padding: 1.2rem 2rem; color: var(--text-muted);"><?= $i++ ?></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--dark);"><?= $n['nama_mapel'] ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['tugas'], 2) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['uts'], 2) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;"><?= number_format($n['uas'], 2) ?></td>
                <td style="padding: 1.2rem 2rem; text-align: center;">
                    <span class="role-badge role-siswa" style="font-size: 0.9rem; font-weight: 700;">
                        <?= number_format($n['nilai_akhir'], 2) ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($nilai)): ?>
            <tr>
                <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    Data nilai belum tersedia.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
@media print {
    .sidebar, .top-navbar, .btn {
        display: none !important;
    }
    .main-wrapper {
        margin-left: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #eee !important;
    }
}
</style>
<?= $this->endSection() ?>
