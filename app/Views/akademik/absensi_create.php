<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Input Absensi Siswa</h2>
    <p>Silakan pilih kelas terlebih dahulu untuk memulai absensi.</p>
</div>

<?php 
    $tgl_input = service('request')->getGet('tanggal') ?: date('Y-m-d'); 
?>

<div class="card" style="margin-bottom: 1.5rem;">
    <form action="<?= base_url('akademik/absensi/create') ?>" method="get" style="display: flex; gap: 15px; align-items: flex-end;">
        <div style="flex: 1;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Pilih Kelas</label>
            <select name="kelas_id" onchange="this.form.submit()" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; background: white;">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach($kelas as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $selected_kelas == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Tanggal</label>
            <input type="date" name="tanggal" value="<?= $tgl_input ?>" onchange="this.form.submit()" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
        </div>
    </form>
</div>

<?php if($selected_kelas): ?>
<div class="card" style="padding: 0; overflow: hidden;">
    <form action="<?= base_url('akademik/absensi/store') ?>" method="post">
        <input type="hidden" name="tanggal" value="<?= $tgl_input ?>">
        <input type="hidden" name="kelas_id" value="<?= $selected_kelas ?>">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: var(--light); border-bottom: 1px solid var(--border); text-align: left;">
                    <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-size: 0.85rem;">NAMA SISWA</th>
                    <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-size: 0.85rem; text-align: center;">STATUS KEHADIRAN</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($siswa as $s): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1.2rem 2rem; font-weight: 600;"><?= $s['nama'] ?></td>
                    <td style="padding: 1.2rem 2rem; text-align: center;">
                        <div style="display: flex; gap: 20px; justify-content: center;">
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; color: #166534;">
                                <input type="radio" name="status[<?= $s['id'] ?>]" value="H" checked> Hadir
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; color: #075985;">
                                <input type="radio" name="status[<?= $s['id'] ?>]" value="I"> Izin
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; color: #854d0e;">
                                <input type="radio" name="status[<?= $s['id'] ?>]" value="S"> Sakit
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; color: #991b1b;">
                                <input type="radio" name="status[<?= $s['id'] ?>]" value="A"> Alfa
                            </label>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($siswa)): ?>
                <tr>
                    <td colspan="2" style="padding: 3rem; text-align: center; color: var(--text-muted);">Tidak ada siswa di kelas ini.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <?php if(!empty($siswa)): ?>
        <div style="padding: 1.5rem 2rem; background: var(--light); text-align: right;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">Simpan Semua Absensi</button>
        </div>
        <?php endif; ?>
    </form>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
