<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - EduSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --sidebar-width: 280px;
            --primary: #6366f1;
            --primary-light: #e0e7ff;
            --secondary: #ec4899;
            --dark: #1e293b;
            --light: #f8fafc;
            --border: #e2e8f0;
            --text-main: #334155;
            --text-muted: #64748b;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid var(--border);
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 10px;
        }

        .sidebar-header {
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
        }

        .brand-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .nav-menu {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-label {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 1rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.8rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover {
            background: var(--light);
            color: var(--primary);
        }

        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s;
        }

        .top-navbar {
            height: 80px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .search-bar {
            background: var(--light);
            padding: 0.6rem 1rem;
            border-radius: 12px;
            width: 300px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--border);
        }

        .search-bar input {
            background: none;
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.9rem;
        }

        .user-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-bell {
            position: relative;
            color: var(--text-muted);
            font-size: 1.2rem;
            cursor: pointer;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 12px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .user-profile:hover {
            background: var(--light);
        }

        .dropdown-menu {
            position: absolute;
            top: 110%;
            right: 0;
            width: 180px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            display: none;
            flex-direction: column;
            padding: 8px;
            animation: fadeIn 0.2s ease-out;
        }

        .user-profile:hover .dropdown-menu {
            display: flex;
        }

        .dropdown-item {
            padding: 10px 15px;
            font-size: 0.9rem;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: var(--light);
            color: var(--primary);
        }

        .avatar {
            width: 32px;
            height: 32px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .user-info span {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark);
        }

        .user-info p {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .content-body {
            padding: 2rem;
        }

        /* Widgets & Shared Components */
        .card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid var(--border);
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }

        .page-title {
            margin-bottom: 2rem;
        }

        .page-title h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .page-title p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Animations */
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .content-body {
            animation: slideIn 0.4s ease-out;
        }

        /* RBAC Specific Styles */
        .role-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-admin { background: #fee2e2; color: #ef4444; }
        .role-guru { background: #e0f2fe; color: #0ea5e9; }
        .role-siswa { background: #f0fdf4; color: #22c55e; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <span class="brand-name">EduSmart</span>
        </div>

        <nav class="nav-menu">
            <div class="nav-label">Main Menu</div>
            <a href="<?= base_url('dashboard') ?>" class="nav-item <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">
                <i class="fas fa-th-large"></i>
                Dashboard
            </a>
            <a href="<?= base_url('agenda') ?>" class="nav-item <?= current_url() == base_url('agenda') ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i>
                Agenda Sekolah
            </a>

            <?php if(in_array(session()->get('role'), ['admin', 'guru'])): ?>
            <div class="nav-label">Data Master</div>
            <a href="<?= base_url('guru') ?>" class="nav-item">
                <i class="fas fa-chalkboard-teacher"></i>
                Data Guru
            </a>
            <a href="<?= base_url('siswa') ?>" class="nav-item">
                <i class="fas fa-user-graduate"></i>
                Data Siswa
            </a>
            <a href="<?= base_url('akademik/kelas') ?>" class="nav-item">
                <i class="fas fa-door-open"></i>
                Data Kelas
            </a>
            <a href="<?= base_url('akademik/mapel') ?>" class="nav-item">
                <i class="fas fa-book"></i>
                Mata Pelajaran
            </a>
            <a href="<?= base_url('pengumuman') ?>" class="nav-item">
                <i class="fas fa-bullhorn"></i>
                Pengumuman
            </a>
            <?php endif; ?>

            <div class="nav-label">E-Learning</div>
            <a href="<?= base_url('elearning/materi') ?>" class="nav-item <?= str_contains(current_url(), 'materi') ? 'active' : '' ?>">
                <i class="fas fa-book-reader"></i>
                Materi Pelajaran
            </a>
            <a href="<?= base_url('elearning/tugas') ?>" class="nav-item <?= str_contains(current_url(), 'tugas') ? 'active' : '' ?>">
                <i class="fas fa-tasks"></i>
                Tugas Siswa
            </a>

            <div class="nav-label">Academic</div>
            <a href="<?= base_url('akademik/jadwal') ?>" class="nav-item">
                <i class="fas fa-calendar-alt"></i>
                <?= session()->get('role') == 'siswa' ? 'Jadwal Pelajaran' : 'Penjadwalan' ?>
            </a>
            <a href="<?= base_url('akademik/absensi') ?>" class="nav-item">
                <i class="fas fa-clipboard-check"></i>
                <?= session()->get('role') == 'siswa' ? 'Kehadiran Saya' : 'Absensi' ?>
            </a>
            <?php if(session()->get('role') != 'siswa'): ?>
            <a href="<?= base_url('akademik/nilai') ?>" class="nav-item">
                <i class="fas fa-star"></i>
                Input Nilai
            </a>
            <?php endif; ?>

            <div class="nav-label">Reports</div>
            <a href="<?= base_url('akademik/raport') ?>" class="nav-item">
                <i class="fas fa-file-invoice"></i>
                <?= session()->get('role') == 'siswa' ? 'Lihat Raport' : 'Raport Siswa' ?>
            </a>

            <div class="nav-label">Account</div>
            <a href="<?= base_url('auth/logout') ?>" class="nav-item" style="color: #ef4444;">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <main class="main-wrapper">
        <header class="top-navbar">
            <div></div> <!-- Placeholder agar posisi user-nav tetap di kanan -->

            <div class="user-nav">
                <?= view_cell('AnnouncementCell') ?>
                <div class="user-profile">
                    <div class="avatar" style="overflow: hidden;">
                        <?php if(session()->get('foto') && file_exists(FCPATH . 'uploads/profile/' . session()->get('foto'))): ?>
                            <img src="<?= base_url('uploads/profile/'.session()->get('foto')) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr(session()->get('username') ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div class="user-info">
                        <span><?= session()->get('username') ?></span>
                        <p class="role-badge role-<?= session()->get('role') ?>"><?= session()->get('role') ?></p>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.7rem; color: var(--text-muted);"></i>
                    
                    <!-- Dropdown Menu -->
                    <div class="dropdown-menu">
                        <a href="<?= base_url('profile') ?>" class="dropdown-item"><i class="fas fa-user-circle"></i> Profile</a>
                        <a href="<?= base_url('profile/settings') ?>" class="dropdown-item"><i class="fas fa-cog"></i> Settings</a>
                        <hr style="margin: 5px 0; border: none; border-top: 1px solid var(--border);">
                        <a href="<?= base_url('auth/logout') ?>" class="dropdown-item" style="color: #ef4444;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <section class="content-body">
            <?= $this->renderSection('content') ?>
        </section>
    </main>

    <script>
        // 1. Notifikasi Flash Data (Success/Error/Info)
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: 'var(--primary)'
            });
        <?php endif; ?>

        // 2. Konfirmasi Hapus Global
        document.addEventListener('click', function (e) {
            if (e.target.closest('.btn-delete')) {
                e.preventDefault();
                const link = e.target.closest('.btn-delete').getAttribute('href');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = link;
                    }
                });
            }
        });
    </script>
</body>
</html>
