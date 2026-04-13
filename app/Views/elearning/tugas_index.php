<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Tugas Siswa</h2>
        <p>Kelola dan kumpulkan tugas tepat waktu.</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <button class="btn btn-primary" onclick="showAddTugas()">
        <i class="fas fa-plus"></i> Buat Tugas Baru
    </button>
    <?php endif; ?>
</div>

<div style="display: flex; flex-direction: column; gap: 1.5rem;">
    <?php foreach($tugas as $t): ?>
    <div class="card" style="padding: 1.5rem; border-left: 6px solid #6366f1;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 100px; font-size: 0.75rem; font-weight: 700;">
                    <?= $t['mapel'] ?>
                </span>
                <h3 style="margin: 10px 0 5px; font-weight: 800; color: var(--dark);"><?= $t['judul'] ?></h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;"><?= $t['deskripsi'] ?></p>
                <div style="display: flex; gap: 20px; font-size: 0.85rem; color: #be123c; font-weight: 600;">
                    <span><i class="fas fa-calendar-alt"></i> Deadline: <?= date('d M Y, H:i', strtotime($t['deadline'])) ?></span>
                </div>
            </div>
            
            <div style="text-align: right;">
                <?php if(session()->get('role') == 'siswa'): ?>
                    <?php 
                        $sudah_kumpul = false;
                        foreach($jawaban as $j) {
                            if($j['tugas_id'] == $t['id'] && $j['user_id'] == session()->get('user_id')) {
                                $sudah_kumpul = true;
                                break;
                            }
                        }
                    ?>
                    <?php if($sudah_kumpul): ?>
                        <div style="color: #059669; font-weight: 700; background: #d1fae5; padding: 10px 20px; border-radius: 12px;">
                            <i class="fas fa-check-circle"></i> Sudah Dikumpulkan
                        </div>
                    <?php else: ?>
                        <button class="btn btn-primary" onclick="submitTugas('<?= $t['id'] ?>', '<?= $t['judul'] ?>')">
                            <i class="fas fa-upload"></i> Kumpulkan Tugas
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn" onclick="viewSubmissions('<?= $t['id'] ?>', '<?= $t['judul'] ?>')" style="background: var(--light); color: var(--primary);">
                        <i class="fas fa-users"></i> Lihat Pengumpulan
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
function showAddTugas() {
    Swal.fire({
        title: 'Buat Tugas Baru',
        html: `
            <form id="form-tugas" action="<?= base_url('elearning/tugas/store') ?>" method="post">
                <input name="judul" class="swal2-input" placeholder="Judul Tugas" required>
                <input name="mapel" class="swal2-input" placeholder="Mata Pelajaran" required>
                <div style="margin: 15px 0; text-align: left; padding: 0 1rem;">
                    <label style="display:block; margin-bottom:5px; font-size:0.8rem;">Deadline Pengumpulan:</label>
                    <input type="datetime-local" name="deadline" class="swal2-input" style="margin-top:0;" required>
                </div>
                <textarea name="deskripsi" class="swal2-textarea" placeholder="Instruksi Tugas..." required></textarea>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Terbitkan Tugas',
        confirmButtonColor: '#6366f1',
        preConfirm: () => {
            const form = document.getElementById('form-tugas');
            if(!form.checkValidity()) {
                Swal.showValidationMessage('Mohon isi semua data!');
                return false;
            }
            form.submit();
        }
    });
}

function submitTugas(id, judul) {
    Swal.fire({
        title: 'Kumpulkan Tugas',
        text: 'Tugas: ' + judul,
        html: `
            <form id="form-submit" action="<?= base_url('elearning/tugas/submit') ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="tugas_id" value="${id}">
                <div style="margin-top: 20px; text-align: left; border: 2px dashed #ddd; padding: 2rem; border-radius: 15px;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #4f46e5; display: block; text-align: center; margin-bottom: 10px;"></i>
                    <input type="file" name="file_jawaban" class="swal2-file" required style="width: 100%;">
                    <p style="font-size: 0.75rem; color: #64748b; text-align: center; margin-top: 10px;">Pilih file jawaban Anda (PDF/JPG/PNG/DOCX)</p>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Kirim Jawaban',
        confirmButtonColor: '#059669',
        preConfirm: () => {
            const form = document.getElementById('form-submit');
            if(!form.checkValidity()) {
                Swal.showValidationMessage('Pilih file dulu!');
                return false;
            }
            form.submit();
        }
    });
}

function viewSubmissions(tugasId, judul) {
    const jawabanData = <?= json_encode($jawaban) ?>;
    const filterJawaban = jawabanData.filter(j => j.tugas_id === tugasId);
    
    let html = '<div style="text-align: left; max-height: 400px; overflow-y: auto;">';
    if(filterJawaban.length === 0) {
        html += '<p style="text-align: center; color: #64748b; padding: 2rem;">Belum ada siswa yang mengumpulkan.</p>';
    } else {
        filterJawaban.forEach((j, i) => {
            html += `
                <div style="padding: 1rem; background: #f8fafc; border-radius: 12px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-weight: 700; display: block;">${j.username}</span>
                        <span style="font-size: 0.75rem; color: #64748b;">Diterima: ${j.submitted_at}</span>
                    </div>
                    <a href="<?= base_url('uploads/tugas/') ?>/${j.file}" target="_blank" class="btn" style="background: #6366f1; color: white; padding: 5px 12px; font-size: 0.8rem;">
                        Buka File
                    </a>
                </div>
            `;
        });
    }
    html += '</div>';

    Swal.fire({
        title: 'Pengumpulan: ' + judul,
        html: html,
        width: '600px',
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#6366f1'
    });
}
</script>
<?= $this->endSection() ?>
