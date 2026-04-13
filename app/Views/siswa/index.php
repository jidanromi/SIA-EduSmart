<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Data Siswa</h2>
        <p>Manajemen data murid EduSmart</p>
    </div>
    <a href="<?= base_url('siswa/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Siswa
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; padding: 1rem; border-radius: 12px; margin-bottom: 2rem;">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Baris Filter dan Pencarian -->
<div style="margin-bottom: 2rem; background: white; padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border); display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
    <form id="filterForm" action="<?= base_url('siswa') ?>" method="get" style="display: flex; gap: 10px; flex: 1; align-items: center;">
        <div style="position: relative; flex: 1;">
            <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" id="keywordSearch" name="keyword" value="<?= $keyword ?>" placeholder="Cari NIS atau Nama..." autocomplete="off" style="width: 100%; padding: 0.7rem 1rem 0.7rem 2.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
        </div>
        <select name="kelas_id" onchange="this.form.submit()" style="padding: 0.7rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none; min-width: 150px;">
            <option value="">-- Semua Kelas --</option>
            <?php foreach($kelas as $k): ?>
            <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
            <?php endforeach; ?>
        </select>
        <?php if($keyword || $kelas_id): ?>
        <a href="<?= base_url('siswa') ?>" class="btn" style="background: var(--light); color: var(--text-muted); padding: 0.7rem 1.5rem; text-decoration: none; border-radius: 12px; font-size: 0.9rem;">
            <i class="fas fa-times"></i> Reset
        </a>
        <?php endif; ?>
    </form>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">NIS</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Nama Murid</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($siswa as $s): ?>
            <tr style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--primary);"><?= $s['nis'] ?></td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="avatar"><?= strtoupper(substr($s['nama'], 0, 1)) ?></div>
                        <span style="font-weight: 500; color: var(--dark);"><?= $s['nama'] ?></span>
                    </div>
                </td>
                <td style="padding: 1.2rem 2rem;">
                    <span class="role-badge role-siswa"><?= $s['nama_kelas'] ?></span>
                </td>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('siswa/edit/'.$s['id']) ?>" style="background: #e0f2fe; color: #0ea5e9; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('siswa/delete/'.$s['id']) ?>" 
                           class="btn-delete"
                           style="background: #fee2e2; color: #ef4444; padding: 8px; border-radius: 8px; text-decoration: none;">
                           <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($siswa)): ?>
            <tr>
                <td colspan="4" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-user-graduate" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data siswa.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Fitur Auto-search dengan delay agar tidak lag saat mengetik
    let timeout = null;
    const keywordSearch = document.getElementById('keywordSearch');
    const filterForm = document.getElementById('filterForm');

    keywordSearch.addEventListener('keyup', function (e) {
        clearTimeout(timeout);
        
        // Jangan submit jika hanya tekan tombol Shift/Ctrl/Alt dll
        if ([16, 17, 18, 20].includes(e.keyCode)) return;

        timeout = setTimeout(function () {
            filterForm.submit();
        }, 600); // Tunggu 0.6 detik setelah berhenti mengetik
    });

    // Letakkan kursor di akhir teks saat halaman reload setelah cari
    const val = keywordSearch.value;
    keywordSearch.value = '';
    keywordSearch.focus();
    keywordSearch.value = val;
</script>
<?= $this->endSection() ?>
