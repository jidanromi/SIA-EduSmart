<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Edit Jadwal Pelajaran</h2>
    <p>Perbarui waktu, kelas, atau pengajar.</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="<?= base_url('akademik/jadwal/update/'.$jadwal['id']) ?>" method="post">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Hari</label>
                <select name="hari" class="form-control" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; background: white;" required>
                    <?php $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; ?>
                    <?php foreach($hari_list as $h): ?>
                    <option value="<?= $h ?>" <?= $jadwal['hari'] == $h ? 'selected' : '' ?>><?= $h ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Sesi Waktu</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="time" name="jam_mulai" value="<?= date('H:i', strtotime($jadwal['jam_mulai'])) ?>" style="padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; flex: 1;" required>
                    <span>-</span>
                    <input type="time" name="jam_selesai" value="<?= date('H:i', strtotime($jadwal['jam_selesai'])) ?>" style="padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; flex: 1;" required>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Mata Pelajaran</label>
            <select name="mapel_id" id="mapel_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required onchange="toggleMapelLainnya(this)">
                <?php foreach($mapel as $m): ?>
                <option value="<?= $m['id'] ?>" <?= $jadwal['mapel_id'] == $m['id'] ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
                <?php endforeach; ?>
                <option value="other" style="font-weight: bold; color: var(--primary);">+ Lainnya (Input Manual)</option>
            </select>
        </div>

        <div id="field_mapel_lainnya" class="form-group" style="margin-bottom: 1.5rem; display: none;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Mata Pelajaran Baru</label>
            <input type="text" name="mapel_lainnya" placeholder="Masukkan nama mata pelajaran..." style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--primary); outline: none;">
        </div>

        <script>
            function toggleMapelLainnya(select) {
                const field = document.getElementById('field_mapel_lainnya');
                const input = field.querySelector('input');

                // Auto-select guru based on mapel_id
                const guruMapping = {
                    <?php foreach($guru as $g): if(isset($g['mapel_id']) && $g['mapel_id']): ?>
                    "<?= $g['mapel_id'] ?>": "<?= $g['id'] ?>",
                    <?php endif; endforeach; ?>
                };

                const selectedMapel = select.value;
                if (guruMapping[selectedMapel]) {
                    document.querySelector('select[name="guru_id"]').value = guruMapping[selectedMapel];
                }
                if (select.value === 'other') {
                    field.style.display = 'block';
                    input.setAttribute('required', 'required');
                    input.focus();
                } else {
                    field.style.display = 'none';
                    input.removeAttribute('required');
                }
            }
        </script>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Kelas</label>
            <select name="kelas_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
                <?php foreach($kelas as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $jadwal['kelas_id'] == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Guru Pengajar</label>
            <select name="guru_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
                <?php foreach($guru as $g): ?>
                <option value="<?= $g['id'] ?>" <?= $jadwal['guru_id'] == $g['id'] ? 'selected' : '' ?>><?= $g['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('akademik/jadwal') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
