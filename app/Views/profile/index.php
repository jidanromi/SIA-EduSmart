<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Profil Saya</h2>
    <p>Kelola informasi personal Anda</p>
</div>

<div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
    <!-- Left Column: Avatar & Summary -->
    <div class="card" style="text-align: center; padding: 2.5rem 1.5rem;">
        <?php if($user['foto'] && file_exists(FCPATH . 'uploads/profile/' . $user['foto'])): ?>
            <img src="<?= base_url('uploads/profile/'.$user['foto']) ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 1.5rem; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <?php else: ?>
            <div style="width: 120px; height: 120px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; margin: 0 auto 1.5rem; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <?= strtoupper(substr($user['username'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <h3 style="margin-bottom: 5px; font-weight: 700;"><?= $profile['nama'] ?? $user['username'] ?></h3>
        <p class="role-badge role-<?= $role ?>" style="display: inline-block; margin-bottom: 1.5rem;"><?= strtoupper($role) ?></p>
        
        <div style="text-align: left; background: #f8fafc; border-radius: 12px; padding: 1rem; font-size: 0.85rem;">
            <div style="margin-bottom: 8px;">
                <span style="color: var(--text-muted); display: block;">Username</span>
                <span style="font-weight: 600; color: var(--dark);"><?= $user['username'] ?></span>
            </div>
            <div>
                <span style="color: var(--text-muted); display: block;">Terdaftar Sejak</span>
                <span style="font-weight: 600; color: var(--dark);"><?= date('d M Y', strtotime($user['created_at'])) ?></span>
            </div>
        </div>

        <?php if($role == 'siswa'): ?>
        <button onclick="showIDCard()" class="btn" style="width: 100%; margin-top: 1.5rem; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white; border: none; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);">
            <i class="fas fa-id-card"></i> Lihat Kartu Pelajar
        </button>
        <?php endif; ?>
    </div>

    <!-- Right Column: Edit Form -->
    <div class="card">
        <h4 style="margin-bottom: 2rem; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user-edit" style="color: var(--primary);"></i> Edit Data Personal
        </h4>
        
        <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Foto Profil Baru</label>
                <div style="display: flex; align-items: center; gap: 15px; background: #f8fafc; padding: 10px; border-radius: 12px; border: 1px dashed var(--border);">
                    <i class="fas fa-image" style="font-size: 1.5rem; color: var(--text-muted); margin-left: 10px;"></i>
                    <input type="file" name="foto" accept="image/*" style="font-size: 0.85rem; color: var(--text-muted);">
                </div>
                <small style="color: var(--text-muted); margin-top: 5px; display: block;">Format: JPG, PNG, WEBP (Maks 2MB)</small>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $profile['nama'] ?? '' ?>" required style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Email</label>
                    <input type="email" name="email" value="<?= $user['email'] ?>" required style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
                </div>
            </div>

            <?php if($role == 'siswa'): ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--text-muted);">NIS (Read Only)</label>
                    <input type="text" value="<?= $profile['nis'] ?>" disabled style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); background: #f1f5f9; cursor: not-allowed;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--text-muted);">Kelas (Read Only)</label>
                    <input type="text" value="Kelas ID: <?= $profile['kelas_id'] ?>" disabled style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); background: #f1f5f9; cursor: not-allowed;">
                </div>
            </div>
            <?php elseif($role == 'guru'): ?>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--text-muted);">NIP (Read Only)</label>
                <input type="text" value="<?= $profile['nip'] ?>" disabled style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); background: #f1f5f9; cursor: not-allowed;">
            </div>
            <?php endif; ?>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Alamat</label>
                <textarea name="alamat" style="width: 100%; min-height: 100px; padding: 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none; resize: vertical;"><?= $profile['alamat'] ?? '' ?></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function showIDCard() {
    const nama = '<?= $profile['nama'] ?? $user['username'] ?>';
    const nis = '<?= $profile['nis'] ?? '-' ?>';
    const foto = '<?= ($user['foto'] && file_exists(FCPATH . 'uploads/profile/' . $user['foto'])) ? base_url('uploads/profile/'.$user['foto']) : "" ?>';
    const initial = '<?= strtoupper(substr($user['username'], 0, 1)) ?>';
    
    let photoHtml = foto ? `<img src="${foto}" style="width: 100px; height: 100px; border-radius: 15px; object-fit: cover; border: 3px solid rgba(255,255,255,0.5);">` 
                         : `<div style="width: 100px; height: 100px; background: rgba(255,255,255,0.2); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: white; border: 3px solid rgba(255,255,255,0.5);">${initial}</div>`;

    const cardHtml = `
        <div style="perspective: 1000px; padding: 10px;">
            <div id="id-card-capture" style="width: 480px; height: 280px; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 20px; position: relative; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.3); color: white; text-align: left; padding: 25px; margin: 0 auto; user-select: none;">
                <!-- Patterns -->
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                
                <!-- Logo & School Name -->
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px;">
                    <div style="width: 35px; height: 35px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; letter-spacing: 1px; font-weight: 800; font-size: 1.1rem;">EDUSMART ACADEMY</h4>
                        <p style="margin: 0; font-size: 0.6rem; opacity: 0.7; text-transform: uppercase; letter-spacing: 2px;">Digital Student Identity</p>
                    </div>
                </div>

                <!-- Main Content -->
                <div style="display: flex; gap: 20px;">
                    <div style="flex-shrink: 0;">
                        ${photoHtml}
                        <div style="margin-top: 15px; width: 100px; height: 40px; background: white; padding: 5px; border-radius: 5px;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${nis}" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                    </div>
                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <div style="margin-bottom: 12px;">
                            <span style="font-size: 0.6rem; text-transform: uppercase; opacity: 0.6; display: block;">Full Name</span>
                            <span style="font-size: 1.1rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; max-width: 250px;">${nama}</span>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <span style="font-size: 0.6rem; text-transform: uppercase; opacity: 0.6; display: block;">Student ID (NIS)</span>
                            <span style="font-size: 1rem; font-weight: 600; font-family: monospace; letter-spacing: 2px;">${nis}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.6rem; text-transform: uppercase; opacity: 0.6; display: block;">Valid Thru</span>
                            <span style="font-size: 0.9rem; font-weight: 600;">30 JUNI 2027</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Decoration -->
                <div style="position: absolute; bottom: 15px; right: 25px; text-align: right;">
                    <span style="font-size: 0.6rem; font-style: italic; opacity: 0.5;">Verified by EduSmart Digital Systems</span>
                </div>
            </div>
            
            <p style="margin-top: 20px; font-size: 0.85rem; color: #64748b;">
                <i class="fas fa-info-circle"></i> Gunakan kartu ini untuk absensi dan identitas resmi sekolah.
            </p>
        </div>
    `;

    Swal.fire({
        html: cardHtml,
        width: '550px',
        showConfirmButton: true,
        confirmButtonText: '<i class="fas fa-download"></i> Download Kartu',
        confirmButtonColor: '#6366f1',
        showCloseButton: true,
        background: 'transparent',
        customClass: {
            popup: 'id-card-modal'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Tips', 'Gunakan screenshot atau fitur "Print" di browser untuk menyimpan kartu Anda.', 'info');
        }
    });
}
</script>
<?= $this->endSection() ?>
