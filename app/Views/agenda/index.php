<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Agenda Sekolah</h2>
        <p>Jadwal kegiatan akademik dan agenda sekolah lainnya.</p>
    </div>
    <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
    <div style="font-size: 0.85rem; background: #e0f2fe; color: #0369a1; padding: 10px 15px; border-radius: 10px; border: 1px solid #bae6fd;">
        <i class="fas fa-info-circle"></i> <b>Tips:</b> Klik pada tanggal di kalender untuk menambah agenda baru.
    </div>
    <?php endif; ?>
</div>

<div class="card" style="padding: 2rem;">
    <div id='calendar'></div>
</div>

<style>
    .fc-toolbar-title { font-weight: 700 !important; font-size: 1.5rem !important; color: var(--dark); }
    .fc-button-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
    .fc-event { cursor: pointer; padding: 2px 5px; border-radius: 4px; border: none !important; }
    .fc-daygrid-event-dot { border-color: white !important; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            events: '<?= base_url('agenda/get_events') ?>',
            editable: false,
            selectable: <?= in_array(session()->get('role'), ['admin', 'guru']) ? 'true' : 'false' ?>,
            
            // Tambah Agenda Baru
            select: function(info) {
                <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
                Swal.fire({
                    title: 'Tambah Agenda Baru',
                    html: `
                        <input id="swal-title" class="swal2-input" placeholder="Judul Agenda">
                        <textarea id="swal-desc" class="swal2-textarea" placeholder="Deskripsi (Opsional)"></textarea>
                        <div style="margin-top: 15px; display: flex; align-items: center; gap: 10px; justify-content: center;">
                            <label>Warna: </label>
                            <input type="color" id="swal-color" value="#6366f1" style="width: 50px; height: 30px; border: none; cursor: pointer;">
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#6366f1',
                    preConfirm: () => {
                        const title = document.getElementById('swal-title').value;
                        if (!title) {
                            Swal.showValidationMessage('Judul tidak boleh kosong!');
                        }
                        return {
                            title: title,
                            description: document.getElementById('swal-desc').value,
                            color: document.getElementById('swal-color').value,
                            start: info.startStr,
                            end: info.endStr,
                            allDay: info.allDay
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = new FormData();
                        formData.append('title', result.value.title);
                        formData.append('description', result.value.description);
                        formData.append('color', result.value.color);
                        formData.append('start', result.value.start);
                        formData.append('end', result.value.end);
                        formData.append('allDay', result.value.allDay);

                        fetch('<?= base_url('agenda/store') ?>', {
                            method: 'POST',
                            body: formData
                        }).then(() => {
                            calendar.refetchEvents();
                            Swal.fire('Berhasil!', 'Agenda telah ditambahkan.', 'success');
                        });
                    }
                });
                <?php endif; ?>
            },

            // Detail / Hapus Agenda
            eventClick: function(info) {
                let buttons = '';
                <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
                buttons = `
                    <button id="btn-delete-event" class="btn" style="background: #ef4444; color: white; margin-top: 15px;">
                        <i class="fas fa-trash"></i> Hapus Agenda
                    </button>
                `;
                <?php endif; ?>

                Swal.fire({
                    title: info.event.title,
                    html: `
                        <div style="text-align: left;">
                            <p><b>Mulai:</b> ${info.event.start.toLocaleString()}</p>
                            ${info.event.end ? `<p><b>Selesai:</b> ${info.event.end.toLocaleString()}</p>` : ''}
                            ${info.event.extendedProps.description ? `<hr><p>${info.event.extendedProps.description}</p>` : ''}
                        </div>
                        ${buttons}
                    `,
                    showConfirmButton: false,
                    showCloseButton: true,
                    didOpen: () => {
                        const deleteBtn = document.getElementById('btn-delete-event');
                        if (deleteBtn) {
                            deleteBtn.onclick = () => {
                                Swal.fire({
                                    title: 'Yakin hapus?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#ef4444'
                                }).then((res) => {
                                    if (res.isConfirmed) {
                                        fetch('<?= base_url('agenda/delete/') ?>' + info.event.id)
                                        .then(() => {
                                            info.event.remove();
                                            Swal.fire('Terhapus!', '', 'success');
                                        });
                                    }
                                });
                            };
                        }
                    }
                });
            }
        });
        calendar.render();
    });
</script>
<?= $this->endSection() ?>
