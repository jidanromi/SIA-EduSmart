<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php if(isset($role) && $role == 'siswa'): ?>
    <!-- SISWA DASHBOARD -->
    <div class="page-title">
        <h2>Dashboard Belajar 🚀</h2>
        <p>Halo <?= session()->get('username') ?>, siap untuk menaklukkan hari ini?</p>
    </div>

    <!-- Motivational Hero -->
    <div class="card" style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white; padding: 2.5rem; border: none; margin-bottom: 2.5rem; position: relative; overflow: hidden;">
        <div style="position: relative; z-index: 2;">
            <h1 style="font-size: 2rem; margin-bottom: 1rem; font-weight: 800;">"<?= $quote ?>"</h1>
            <p style="font-size: 1.1rem; opacity: 0.9; font-weight: 500;">– Tetap semangat dan berikan yang terbaik!</p>
        </div>
        <div style="position: absolute; right: -50px; bottom: -50px; font-size: 15rem; opacity: 0.1; transform: rotate(-15deg);">
            <i class="fas fa-graduation-cap"></i>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <!-- Left Column: Stats & Schedule -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="card" style="border-top: 4px solid #10b981;">
                    <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; margin-bottom: 10px;">KEHADIRAN KAMU</div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; color: #10b981;"><?= $total_hadir ?> <span style="font-size: 1rem; color: var(--text-muted); font-weight: 500;">Hari</span></h3>
                    <p style="font-size: 0.8rem; margin-top: 5px;">Terus tingkatkan kedisiplinan!</p>
                </div>
                <div class="card" style="border-top: 4px solid #f59e0b;">
                    <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; margin-bottom: 10px;">PELAJARAN HARI INI</div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; color: #f59e0b;"><?= $total_pelajaran ?> <span style="font-size: 1rem; color: var(--text-muted); font-weight: 500;">Mapel</span></h3>
                    <p style="font-size: 0.8rem; margin-top: 5px;">Persiapkan bukumu!</p>
                </div>
            </div>

            <!-- Schedule Card -->
            <div class="card">
                <h4 style="font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-calendar-day" style="color: var(--primary);"></i> Jadwal Pelajaran Hari Ini
                </h4>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php if(empty($jadwal_hari_ini)): ?>
                        <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i class="fas fa-coffee" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                            Tidak ada jadwal pelajaran hari ini. Selamat beristirahat!
                        </div>
                    <?php else: ?>
                        <?php foreach($jadwal_hari_ini as $j): ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border);">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 45px; height: 45px; background: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-weight: 700; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <?= substr($j['nama_mapel'], 0, 1) ?>
                                </div>
                                <div>
                                    <h5 style="margin: 0; font-weight: 700; color: var(--dark);"><?= $j['nama_mapel'] ?></h5>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);"><i class="far fa-clock"></i> <?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?></span>
                                </div>
                            </div>
                            <span style="background: #e0e7ff; color: #6366f1; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700;">Ruang <?= $j['ruangan'] ?? 'A1' ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Motivation & Reminders -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <div class="card" style="background: #fffbeb; border: 1px solid #fef3c7;">
                <h4 style="font-weight: 700; margin-bottom: 1rem; color: #92400e;">💡 Tips Belajar Efektif</h4>
                <ul style="padding-left: 20px; font-size: 0.9rem; color: #92400e; display: flex; flex-direction: column; gap: 10px;">
                    <li>Gunakan teknik Pomodoro (25 mnt belajar, 5 mnt istirahat).</li>
                    <li>Singkirkan HP saat fokus belajar.</li>
                    <li>Jangan lupa minum air putih agar konsentrasi terjaga.</li>
                    <li>Tanyakan hal yang tidak dipahami pada guru.</li>
                </ul>
            </div>

                <div class="card">
                    <h4 style="font-weight: 700; margin-bottom: 1.5rem;">Aktivitas Belajarmu</h4>
                    <div style="text-align: center; padding: 2rem;">
                            <div style="width: 100px; height: 100px; border-radius: 50%; border: 8px solid #f1f5f9; border-top-color: #6366f1; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 1.5rem; font-weight: 800; color: var(--dark);">85%</span>
                            </div>
                            <p style="font-size: 0.9rem; font-weight: 600; color: var(--dark);">Progres Semester Ini</p>
                            <p style="font-size: 0.8rem; color: var(--text-muted);">Satu langkah lagi menuju kesuksesan!</p>
                    </div>
                </div>

                <!-- Pengumuman for Siswa -->
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h4 style="font-weight: 700; font-size: 1.1rem;"><i class="fas fa-bullhorn" style="color: #ec4899;"></i> Pengumuman Terbaru</h4>
                        <a href="javascript:void(0)" onclick="viewAllPengumuman()" style="color: var(--primary); font-size: 0.85rem; font-weight: 600; text-decoration: none;">View All</a>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach(array_slice($pengumuman, 0, 3) as $p): ?>
                        <div style="padding: 1rem; background: #f8fafc; border-radius: 12px; border-left: 4px solid #ec4899;">
                            <span style="font-size: 0.75rem; color: var(--text-muted);"><?= date('M d, Y', strtotime($p['created_at'])) ?></span>
                            <h5 style="margin: 4px 0; color: var(--dark);"><?= $p['judul'] ?></h5>
                            <p style="font-size: 0.85rem; color: var(--text-muted);"><?= $p['isi'] ?></p>
                        </div>
                        <?php endforeach; ?>
                        <?php if(empty($pengumuman)): ?>
                        <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Belum ada pengumuman terbaru.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </div>

<?php else: ?>
    <!-- ADMIN/GURU DASHBOARD (Original) -->
    <div class="page-title">
        <h2>Welcome back, <?= session()->get('username') ?>! 👋</h2>
        <p>Here's what's happening in your school today.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card" style="display: flex; align-items: center; gap: 20px; border-left: 5px solid #6366f1;">
            <div style="background: #e0e7ff; color: #6366f1; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Total Guru</p>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: var(--dark);"><?= $count_guru ?></h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 20px; border-left: 5px solid #22c55e;">
            <div style="background: #dcfce7; color: #22c55e; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Total Siswa</p>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: var(--dark);"><?= $count_siswa ?></h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 20px; border-left: 5px solid #ef4444;">
            <div style="background: #fee2e2; color: #ef4444; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-door-open"></i>
            </div>
            <div>
                <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Total Kelas</p>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: var(--dark);"><?= $count_kelas ?></h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 20px; border-left: 5px solid #f59e0b;">
            <div style="background: #fef3c7; color: #f59e0b; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">Mata Pelajaran</p>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: var(--dark);"><?= $count_mapel ?></h3>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h4 style="font-weight: 700; font-size: 1.1rem;">Pengumuman Terbaru</h4>
                <a href="javascript:void(0)" onclick="viewAllPengumuman()" style="color: var(--primary); font-size: 0.85rem; font-weight: 600; text-decoration: none;">View All</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach(array_slice($pengumuman, 0, 3) as $p): ?>
                <div style="padding: 1rem; background: var(--light); border-radius: 12px; border-left: 4px solid <?= sprintf('#%06X', mt_rand(0, 0xFFFFFF)) ?>;">
                    <span style="font-size: 0.75rem; color: var(--text-muted);"><?= date('M d, Y', strtotime($p['created_at'])) ?></span>
                    <h5 style="margin: 4px 0; color: var(--dark);"><?= $p['judul'] ?></h5>
                    <p style="font-size: 0.85rem; color: var(--text-muted);"><?= $p['isi'] ?></p>
                </div>
                <?php endforeach; ?>
                <?php if(empty($pengumuman)): ?>
                <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Belum ada pengumuman terbaru.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <h4 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 1.5rem;">Recent Activities</h4>
            <div style="display: flex; flex-direction: column; gap: 1.2rem;">
                <div style="display: flex; gap: 12px;">
                    <div style="min-width: 8px; height: 8px; border-radius: 50%; background: var(--primary); margin-top: 6px;"></div>
                    <div>
                        <p style="font-size: 0.85rem; font-weight: 600; color: var(--dark);">Absensi Kelas X-IPA-1 telah diisi</p>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">10 minutes ago</span>
                    </div>
                </div>
                <div style="display: flex; gap: 12px;">
                    <div style="min-width: 8px; height: 8px; border-radius: 50%; background: var(--secondary); margin-top: 6px;"></div>
                    <div>
                        <p style="font-size: 0.85rem; font-weight: 600; color: var(--dark);">Nilai Matematika ditambahkan</p>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">2 hours ago</span>
                    </div>
                </div>
                <div style="display: flex; gap: 12px;">
                    <div style="min-width: 8px; height: 8px; border-radius: 50%; background: #22c55e; margin-top: 6px;"></div>
                    <div>
                        <p style="font-size: 0.85rem; font-weight: 600; color: var(--dark);">Admin menambahkan Guru baru</p>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">5 hours ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if(isset($urgent) && !empty($urgent) && !session()->get('urgent_shown')): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '📢 PENGUMUMAN PENTING!',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <h3 style="color: #be123c; margin-bottom: 15px; font-weight: 800;"><?= $urgent['judul'] ?></h3>
                    <div style="background: #fff1f2; border-left: 5px solid #be123c; padding: 1.5rem; border-radius: 12px; font-size: 1.1rem; line-height: 1.6; color: #991b1b;">
                        <?= $urgent['isi'] ?>
                    </div>
                    <p style="margin-top: 15px; font-size: 0.85rem; color: #64748b;">Diterbitkan pada: <?= date('d M Y H:i', strtotime($urgent['created_at'])) ?></p>
                </div>
            `,
            icon: 'warning',
            width: '700px',
            confirmButtonText: 'Saya Mengerti',
            confirmButtonColor: '#be123c',
            backdrop: `rgba(190, 18, 60, 0.4)`,
            allowOutsideClick: false
        });
    });
</script>
<?php session()->set('urgent_shown', true); ?>
<?php endif; ?>

<script>
function viewAllPengumuman() {
    const pengumuman = <?= json_encode($pengumuman) ?>;
    let html = '<div style="text-align: left; max-height: 400px; overflow-y: auto; padding-right: 10px;">';
    
    if (pengumuman.length === 0) {
        html += '<p style="text-align: center; color: #64748b;">Belum ada pengumuman.</p>';
    } else {
        pengumuman.forEach(p => {
            html += `
                <div style="padding: 1rem; background: #f8fafc; border-radius: 12px; border-left: 4px solid #6366f1; margin-bottom: 1rem;">
                    <span style="font-size: 0.75rem; color: #64748b;">${p.created_at}</span>
                    <h5 style="margin: 4px 0; color: #1e293b; font-size: 1rem;">${p.judul}</h5>
                    <p style="font-size: 0.85rem; color: #475569; line-height: 1.5;">${p.isi}</p>
                </div>
            `;
        });
    }
    html += '</div>';

    Swal.fire({
        title: 'Semua Pengumuman',
        html: html,
        width: '600px',
        showConfirmButton: true,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#6366f1'
    });
}
</script>
<?= $this->endSection() ?>
