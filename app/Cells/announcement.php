<div class="notification-bell" onclick="showNotifications()" style="position: relative; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; transition: all 0.2s; background: transparent;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
    <i class="far fa-bell" style="font-size: 1.25rem; color: var(--text-muted);"></i>
    <?php if($count > 0): ?>
    <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 0.65rem; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 2px solid white;">
        <?= $count ?>
    </span>
    <?php endif; ?>
</div>

<script>
function showNotifications() {
    const pengumuman = <?= json_encode($pengumuman) ?>;
    let html = '<div style="text-align: left; max-height: 400px; overflow-y: auto; padding-right: 10px;">';
    
    if (pengumuman.length === 0) {
        html += '<p style="text-align: center; color: #64748b; padding: 1rem;">Belum ada notifikasi baru.</p>';
    } else {
        pengumuman.forEach(p => {
            html += `
                <div style="padding: 1rem; background: #f8fafc; border-radius: 12px; border-left: 4px solid #6366f1; margin-bottom: 1rem; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                    <span style="font-size: 0.75rem; color: #64748b;"><i class="far fa-clock"></i> ${p.created_at}</span>
                    <h5 style="margin: 4px 0; color: #1e293b; font-size: 1rem; font-weight: 700;">${p.judul}</h5>
                    <p style="font-size: 0.85rem; color: #475569; line-height: 1.5;">${p.isi}</p>
                </div>
            `;
        });
    }
    html += '</div>';

    Swal.fire({
        title: '<div style="display:flex; align-items:center; gap:10px;"><i class="fas fa-bell" style="color:#f59e0b;"></i> Notifikasi</div>',
        html: html,
        width: '500px',
        showConfirmButton: true,
        confirmButtonText: 'Tandai Semua Dibaca',
        confirmButtonColor: '#6366f1',
        showCloseButton: true
    });
}
</script>
