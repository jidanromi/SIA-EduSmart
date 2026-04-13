<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Pengaturan Akun</h2>
    <p>Kelola keamanan akun Anda</p>
</div>

<div class="card" style="max-width: 600px;">
    <h4 style="margin-bottom: 2rem; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-lock" style="color: var(--secondary);"></i> Ubah Password
    </h4>
    
    <form action="<?= base_url('profile/password_update') ?>" method="post">
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Password Baru</label>
            <input type="password" name="new_password" required placeholder="Masukkan password baru" style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--dark);">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" required placeholder="Ulangi password baru" style="width: 100%; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid var(--border); outline: none;">
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" class="btn" style="background: var(--secondary); color: white;">
                <i class="fas fa-key"></i> Update Password
            </button>
        </div>
    </form>
</div>

<div class="card" style="max-width: 600px; border-left: 4px solid #f59e0b; background: #fffbeb;">
    <h4 style="color: #92400e; margin-bottom: 10px;"><i class="fas fa-exclamation-triangle"></i> Tips Keamanan</h4>
    <p style="font-size: 0.85rem; color: #92400e; line-height: 1.5;">
        Pastikan password Anda memiliki minimal 8 karakter dan kombinasi huruf serta angka agar akun Anda tetap aman. Jangan beritahukan password Anda kepada siapa pun.
    </p>
</div>
<?= $this->endSection() ?>
