<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-title">
    <h2>Tambah Jadwal Baru</h2>
    <p>Tentukan waktu, kelas, dan pengajar untuk mata pelajaran.</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="<?= base_url('akademik/jadwal/store') ?>" method="post">
        <!-- Mode Istirahat Toggle -->
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px; background: #f0f9ff; padding: 1rem; border-radius: 12px; border: 1px solid #bae6fd;">
            <input type="checkbox" id="is_istirahat" name="is_istirahat" onchange="toggleIstirahatMode(this)" style="width: 20px; height: 20px; cursor: pointer;">
            <label for="is_istirahat" style="font-weight: 600; color: #0369a1; cursor: pointer; user-select: none;">Ini adalah Jadwal Istirahat</label>
        </div>

        <div id="form-fields">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Hari</label>
                <select name="hari" class="form-control" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; background: white;" required>
                    <option value="">-- Pilih Hari --</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 1.2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Sesi Waktu</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="time" name="jam_mulai" style="padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; flex: 1;" required>
                    <span>-</span>
                    <input type="time" name="jam_selesai" style="padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none; flex: 1;" required>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Mata Pelajaran</label>
            <select name="mapel_id" id="mapel_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required onchange="toggleMapelLainnya(this)">
                <option value="">-- Pilih Mapel --</option>
                <?php foreach($mapel as $m): ?>
                <option value="<?= $m['id'] ?>"><?= $m['nama_mapel'] ?></option>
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
                <option value="">-- Pilih Kelas --</option>
                <?php foreach($kelas as $k): ?>
                <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Guru Pengajar</label>
            <select name="guru_id" style="width: 100%; padding: 0.8rem; border-radius: 12px; border: 1px solid var(--border); outline: none;" required>
                <option value="">-- Pilih Guru --</option>
                <?php foreach($guru as $g): ?>
                <option value="<?= $g['id'] ?>"><?= $g['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        </div> <!-- End form-fields -->

        <script>
            function toggleIstirahatMode(checkbox) {
                const mapelSelect = document.getElementById('mapel_id');
                const fieldLainnya = document.getElementById('field_mapel_lainnya');
                const inputLainnya = fieldLainnya.querySelector('input');
                const kelasGroup = document.querySelector('select[name="kelas_id"]').closest('.form-group');
                const guruGroup = document.querySelector('select[name="guru_id"]').closest('.form-group');
                
                if (checkbox.checked) {
                    // Set to Other & Fill "Istirahat"
                    mapelSelect.value = 'other';
                    mapelSelect.closest('.form-group').style.display = 'none';
                    fieldLainnya.style.display = 'block';
                    inputLainnya.value = 'Istirahat';
                    inputLainnya.setAttribute('readonly', 'readonly');
                    
                    // Hide Class & Teacher
                    kelasGroup.style.display = 'none';
                    guruGroup.style.display = 'none';
                    document.querySelector('select[name="kelas_id"]').removeAttribute('required');
                    document.querySelector('select[name="guru_id"]').removeAttribute('required');
                } else {
                    // Reset
                    mapelSelect.value = '';
                    mapelSelect.closest('.form-group').style.display = 'block';
                    fieldLainnya.style.display = 'none';
                    inputLainnya.value = '';
                    inputLainnya.removeAttribute('readonly');
                    
                    // Show Class & Teacher
                    kelasGroup.style.display = 'block';
                    guruGroup.style.display = 'block';
                    document.querySelector('select[name="kelas_id"]').setAttribute('required', 'required');
                    document.querySelector('select[name="guru_id"]').setAttribute('required', 'required');
                }
            }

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

        <div style="display: flex; gap: 10px; margin-top: 1rem;">
            <a href="<?= base_url('akademik/jadwal') ?>" class="btn" style="background: var(--light); color: var(--text-muted);">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
