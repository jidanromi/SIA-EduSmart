<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Jadwal Pelajaran</h2>
        <p>Atur waktu kegiatan belajar mengajar</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <a href="<?= base_url('akademik/jadwal/create') ?>" class="btn btn-primary">
        <i class="fas fa-calendar-plus"></i> Tambah Jadwal
    </a>
    <?php endif; ?>
</div>

<div class="day-filters" style="display: flex; gap: 10px; margin-bottom: 2rem; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none;">
    <button class="day-btn active" data-day="all" style="padding: 0.7rem 1.5rem; border-radius: 12px; border: none; background: var(--primary); color: white; cursor: pointer; font-weight: 600; transition: all 0.3s; white-space: nowrap; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);">Semua Hari</button>
    <?php 
    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    foreach($days as $day): 
    ?>
    <button class="day-btn" data-day="<?= $day ?>" style="padding: 0.7rem 1.5rem; border-radius: 12px; border: 1px solid var(--border); background: white; color: var(--text-muted); cursor: pointer; font-weight: 600; transition: all 0.3s; white-space: nowrap;"><?= $day ?></button>
    <?php endforeach; ?>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;" id="table-jadwal">
        <thead>
            <tr style="background: var(--light); border-bottom: 1px solid var(--border);">
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Hari</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Jam</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Mata Pelajaran</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Kelas</th>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Guru</th>
                <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
                <th style="padding: 1.2rem 2rem; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($jadwal as $j): ?>
            <tr data-day="<?= $j['hari'] ?>" style="border-bottom: 1px solid var(--border); transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding: 1.2rem 2rem;"><span class="role-badge role-admin"><?= $j['hari'] ?></span></td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--primary);">
                    <?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?>
                </td>
                <td style="padding: 1.2rem 2rem; font-weight: 600; color: var(--dark);"><?= $j['nama_mapel'] ?></td>
                <td style="padding: 1.2rem 2rem;"><span class="role-badge role-siswa"><?= $j['nama_kelas'] ?? '-' ?></span></td>
                <td style="padding: 1.2rem 2rem; color: var(--text-muted);"><?= $j['nama_guru'] ?? '-' ?></td>
                <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
                <td style="padding: 1.2rem 2rem;">
                    <div style="display: flex; gap: 8px;">
                        <a href="<?= base_url('akademik/jadwal/edit/'.$j['id']) ?>" style="background: #e0f2fe; color: #0ea5e9; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('akademik/jadwal/delete/'.$j['id']) ?>" class="btn-delete" style="background: #fee2e2; color: #ef4444; padding: 8px; border-radius: 8px; text-decoration: none;"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            <tr id="empty-state" style="display: <?= empty($jadwal) ? '' : 'none' ?>;">
                <td colspan="<?= session()->get('role') == 'siswa' ? '5' : '6' ?>" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada jadwal untuk hari ini.
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
document.querySelectorAll('.day-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const day = this.getAttribute('data-day');
        
        // Update UI Active State
        document.querySelectorAll('.day-btn').forEach(b => {
            b.classList.remove('active');
            b.style.background = 'white';
            b.style.color = 'var(--text-muted)';
            b.style.border = '1px solid var(--border)';
            b.style.boxShadow = 'none';
        });
        
        this.classList.add('active');
        this.style.background = 'var(--primary)';
        this.style.color = 'white';
        this.style.border = 'none';
        this.style.boxShadow = '0 4px 12px rgba(99, 102, 241, 0.25)';
        
        // Filter Logic
        const rows = document.querySelectorAll('tbody tr:not(#empty-state)');
        let found = false;
        
        rows.forEach(row => {
            if (day === 'all' || row.getAttribute('data-day') === day) {
                row.style.display = '';
                found = true;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Toggle Empty State
        document.getElementById('empty-state').style.display = found ? 'none' : '';
    });
});
</script>
<?= $this->endSection() ?>
