<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Materi Pelajaran</h2>
        <p>Akses semua dokumen materi dan bahan ajar di sini.</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <button class="btn btn-primary" onclick="showAddMateri()">
        <i class="fas fa-plus"></i> Upload Materi
    </button>
    <?php endif; ?>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    <?php foreach($materi as $m): ?>
    <div class="card" style="padding: 1.5rem; transition: transform 0.2s;">
        <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <div style="width: 50px; height: 50px; background: #e0e7ff; color: #4f46e5; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-file-pdf"></i>
            </div>
            <div style="flex: 1;">
                <h4 style="font-weight: 700; margin-bottom: 5px; color: var(--dark);"><?= $m['judul'] ?></h4>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 10px;">
                    <i class="fas fa-tag"></i> <?= $m['mapel'] ?>
                </p>
                <div style="font-size: 0.75rem; color: var(--text-muted);">
                    Oleh: <?= $m['uploader'] ?> | <?= date('d M Y', strtotime($m['created_at'])) ?>
                </div>
            </div>
        </div>
        <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid var(--border);">
        <div style="display: flex; gap: 10px;">
            <button onclick="previewFile('<?= base_url('uploads/materi/'.$m['file']) ?>', '<?= $m['judul'] ?>')" class="btn" style="background: var(--primary-light); color: var(--primary); padding: 10px; border-radius: 10px; border: none; cursor: pointer;">
                <i class="fas fa-eye"></i>
            </button>
            <a href="<?= base_url('uploads/materi/'.$m['file']) ?>" target="_blank" class="btn" style="background: #f1f5f9; color: var(--dark); flex: 1; font-size: 0.8rem;">
                <i class="fas fa-download"></i> Download
            </a>
            <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
            <a href="<?= base_url('elearning/materi/delete/'.$m['id']) ?>" class="btn-delete" style="padding: 10px; color: #ef4444; background: #fee2e2; border-radius: 10px;">
                <i class="fas fa-trash"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if(empty($materi)): ?>
    <div class="card" style="width: 100%; text-align: center; padding: 3rem; color: var(--text-muted);">
        <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
        <p>Belum ada materi pelajaran yang diunggah.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function previewFile(url, judul) {
    const extension = url.split('.').pop().toLowerCase();
    let content = '';

    if (extension === 'pdf') {
        content = `<iframe src="${url}#toolbar=0" style="width:100%; height:550px; border:none; border-radius:10px;"></iframe>`;
    } else if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(extension)) {
        content = `<img src="${url}" style="max-width:100%; border-radius:10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">`;
    } else {
        content = `
            <div style="text-align:center; padding: 2rem;">
                <i class="fas fa-file-alt" style="font-size:3rem; color:#64748b; margin-bottom:1rem;"></i>
                <p>Pratinjau tidak tersedia untuk format ini.</p>
                <a href="${url}" target="_blank" class="btn btn-primary" style="margin-top:10px;">Buka di Tab Baru</a>
            </div>
        `;
    }

    Swal.fire({
        title: judul,
        html: content,
        width: '900px',
        showConfirmButton: false,
        showCloseButton: true,
        padding: '1.5rem',
        background: '#fff',
        backdrop: `rgba(0,0,0,0.6)`
    });
}

function showAddMateri() {
    Swal.fire({
        title: 'Upload Materi Baru',
        html: `
            <form id="form-materi" action="<?= base_url('elearning/materi/store') ?>" method="post" enctype="multipart/form-data">
                <input name="judul" class="swal2-input" placeholder="Judul Materi" required>
                <input name="mapel" class="swal2-input" placeholder="Mata Pelajaran" required>
                <div style="margin-top: 15px;">
                    <label style="display:block; margin-bottom:5px; font-size:0.8rem;">Pilih File (PDF/Doc/Image):</label>
                    <input type="file" name="file_materi" class="swal2-file" required>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Upload Sekarang',
        confirmButtonColor: '#6366f1',
        preConfirm: () => {
            const form = document.getElementById('form-materi');
            if(!form.checkValidity()) {
                Swal.showValidationMessage('Semua kolom harus diisi!');
                return false;
            }
            form.submit();
        }
    });
}
</script>
<?= $this->endSection() ?>
