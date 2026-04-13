<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Data Guru</h2>
        <p>Manajemen data tenaga pengajar EduSmart</p>
    </div>
    <a href="<?= base_url('guru/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Guru
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; padding: 1rem; border-radius: 12px; margin-bottom: 2rem;">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Baris Filter dan Pencarian Otomatis -->
<div style="margin-bottom: 2rem; background: white; padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border); display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
    <form id="filterFormGuru" action="<?= base_url('guru') ?>" method="get" style="display: flex; gap: 10px; flex: 1; align-items: center;">
        <div style="position: relative; flex: 1;">
            <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" id="keywordGuru" name="keyword" value="<?= $keyword ?>" placeholder="Cari NIP atau Nama Guru..." autocomplete="off" style="width: 100%; padding: 0.7rem 1rem 0.7rem 2.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
        </div>
        <select name="mapel_id" onchange="this.form.submit()" style="padding: 0.7rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none; min-width: 180px;">
            <option value="">-- Semua Mapel --</option>
            <?php foreach($mapel as $m): ?>
            <option value="<?= $m['id'] ?>" <?= $mapel_id == $m['id'] ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
            <?php endforeach; ?>
        </select>
        <?php if($keyword || $mapel_id): ?>
        <a href="<?= base_url('guru') ?>" class="btn" style="background: var(--light); color: var(--text-muted); padding: 0.7rem 1.5rem; text-decoration: none; border-radius: 12px; font-size: 0.9rem;">
            <i class="fas fa-times"></i> Reset
        </a>
        <?php endif; ?>
    </form>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">NIP</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Lengkap</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Alamat</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Mata Pelajaran</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($guru as $g): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--primary);"><?= $g['nip'] ?></td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="avatar"><?= strtoupper(substr($g['nama'], 0, 1)) ?></div>
                        <span style="font-weight: 500; color: var(--dark);"><?= $g['nama'] ?></span>
                    </div>
                </td>
                <td style="padding: 1.2rem 2rem; color: var(--text-muted); font-size: 0.9rem;"><?= $g['alamat'] ?></td>
                <td style="padding: 1.2rem 2rem;"><span class="role-badge role-admin" style="background: #f0fdf4; color: #16a34a;"><?= $g['nama_mapel'] ?? '-' ?></span></td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('guru/edit/'.$g['id']) ?>" style="background: #e0f2fe; color: #0ea5e9; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('guru/delete/'.$g['id']) ?>" 
                           class="btn-delete"
                           style="background: #fee2e2; color: #ef4444; padding: 8px; border-radius: 8px; text-decoration: none;">
                           <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($guru)): ?>
            <tr>
                <td colspan="5" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data guru.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Fitur Auto-search untuk Guru dengan delay
    let timeout = null;
    const keywordGuru = document.getElementById('keywordGuru');
    const filterFormGuru = document.getElementById('filterFormGuru');

    keywordGuru.addEventListener('keyup', function (e) {
        clearTimeout(timeout);
        if ([16, 17, 18, 20].includes(e.keyCode)) return;

        timeout = setTimeout(function () {
            filterFormGuru.submit();
        }, 600);
    });

    // Menjaga kursor tetap di posisi saat reload
    const val = keywordGuru.value;
    if (val) {
        keywordGuru.value = '';
        keywordGuru.focus();
        keywordGuru.value = val;
    }
</script>
<?= $this->endSection() ?>
