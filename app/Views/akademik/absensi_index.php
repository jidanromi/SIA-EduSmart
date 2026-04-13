<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2><?= session()->get('role') == 'siswa' ? 'Kehadiran Saya' : 'Absensi Siswa' ?></h2>
        <p><?= session()->get('role') == 'siswa' ? 'Rekap kehadiran Anda di sekolah' : 'Rekap kehadiran harian siswa' ?></p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <form action="<?= base_url('akademik/absensi') ?>" method="get" style="display: flex; gap: 10px;">
            <?php if(session()->get('role') != 'siswa'): ?>
            <select name="kelas_id" onchange="this.form.submit()" style="padding: 0.6rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
                <option value="">-- Semua Kelas --</option>
                <?php foreach($kelas as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>
            <input type="date" name="tanggal" value="<?= $tanggal ?>" onchange="this.form.submit()" style="padding: 0.6rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
            <button type="submit" class="btn btn-primary" style="background: #6366f1;"><i class="fas fa-filter"></i> Filter</button>
        </form>
        <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
        <a href="<?= base_url('akademik/absensi/create') ?>" class="btn" style="background: #ec4899; color: white;">
            <i class="fas fa-plus"></i> Input Absensi
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Tanggal</th>
                <?php if(session()->get('role') != 'siswa'): ?>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Siswa</th>
                <?php endif; ?>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($absensi as $a): ?>
            <tr style="border-bottom: 1px solid var(--border);">
                <td style="padding: 1.2rem 2rem;"><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                <?php if(session()->get('role') != 'siswa'): ?>
                <td style="padding: 1.2rem 2rem; font-weight: 600;"><?= $a['nama_siswa'] ?></td>
                <?php endif; ?>
                <td style="padding: 1.2rem 2rem;"><span class="role-badge role-guru"><?= $a['nama_kelas'] ?></span></td>
                <td style="padding: 1.2rem 2rem;">
                    <?php 
                        $badgeClass = '';
                        $statusText = '';
                        switch($a['status']) {
                            case 'H': $badgeClass = 'role-siswa'; $statusText = 'Hadir'; break;
                            case 'I': $badgeClass = 'role-guru'; $statusText = 'Izin'; break;
                            case 'S': $badgeClass = 'role-guru'; $statusText = 'Sakit'; break;
                            case 'A': $badgeClass = 'role-admin'; $statusText = 'Alfa'; break;
                        }
                    ?>
                    <span class="role-badge <?= $badgeClass ?>"><?= $statusText ?></span>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($absensi)): ?>
            <tr>
                <td colspan="<?= session()->get('role') == 'siswa' ? '3' : '4' ?>" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-clipboard-user" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data absensi untuk hari ini.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
