<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->get('/auth', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');

$routes->group('guru', function($routes) {
    $routes->get('/', 'Guru::index');
    $routes->get('create', 'Guru::create');
    $routes->post('store', 'Guru::store');
    $routes->get('edit/(:num)', 'Guru::edit/$1');
    $routes->post('update/(:num)', 'Guru::update/$1');
    $routes->get('delete/(:num)', 'Guru::delete/$1');
});

$routes->group('siswa', function($routes) {
    $routes->get('/', 'Siswa::index');
    $routes->get('create', 'Siswa::create');
    $routes->post('store', 'Siswa::store');
    $routes->get('edit/(:num)', 'Siswa::edit/$1');
    $routes->post('update/(:num)', 'Siswa::update/$1');
    $routes->get('delete/(:num)', 'Siswa::delete/$1');
});

$routes->group('akademik', function($routes) {
    $routes->get('kelas', 'Akademik::kelas');
    $routes->get('kelas/create', 'Akademik::kelas_create');
    $routes->post('kelas/store', 'Akademik::kelas_store');
    $routes->get('kelas/edit/(:num)', 'Akademik::kelas_edit/$1');
    $routes->post('kelas/update/(:num)', 'Akademik::kelas_update/$1');
    $routes->get('kelas/delete/(:num)', 'Akademik::kelas_delete/$1');
    $routes->get('mapel', 'Akademik::mapel');
    $routes->get('mapel/create', 'Akademik::mapel_create');
    $routes->post('mapel/store', 'Akademik::mapel_store');
    $routes->get('mapel/delete/(:num)', 'Akademik::mapel_delete/$1');
    $routes->get('jadwal', 'Akademik::jadwal');
    $routes->get('jadwal/create', 'Akademik::jadwal_create');
    $routes->post('jadwal/store', 'Akademik::jadwal_store');
    $routes->get('jadwal/edit/(:num)', 'Akademik::jadwal_edit/$1');
    $routes->post('jadwal/update/(:num)', 'Akademik::jadwal_update/$1');
    $routes->get('jadwal/delete/(:num)', 'Akademik::jadwal_delete/$1');
    $routes->get('absensi', 'Akademik::absensi');
    $routes->get('absensi/create', 'Akademik::absensi_create');
    $routes->post('absensi/store', 'Akademik::absensi_store');
    $routes->get('nilai', 'Akademik::nilai');
    $routes->get('nilai/create', 'Akademik::nilai_create');
    $routes->post('nilai/store', 'Akademik::nilai_store');
    $routes->get('raport', 'Akademik::raport');
    $routes->get('raport/print/(:num)', 'Akademik::raport_print/$1');
});

$routes->group('pengumuman', function($routes) {
    $routes->get('/', 'Pengumuman::index');
    $routes->get('create', 'Pengumuman::create');
    $routes->post('store', 'Pengumuman::store');
    $routes->get('edit/(:num)', 'Pengumuman::edit/$1');
    $routes->post('update/(:num)', 'Pengumuman::update/$1');
    $routes->get('delete/(:num)', 'Pengumuman::delete/$1');
});

$routes->get('/profile', 'Profile::index');
$routes->post('/profile/update', 'Profile::update');
$routes->get('/profile/settings', 'Profile::settings');
$routes->post('/profile/password_update', 'Profile::password_update');

$routes->group('agenda', function($routes) {
    $routes->get('/', 'Agenda::index');
    $routes->get('get_events', 'Agenda::get_events');
    $routes->post('store', 'Agenda::store');
    $routes->get('delete/(:any)', 'Agenda::delete/$1');
});

$routes->group('elearning', function($routes) {
    $routes->get('materi', 'ELearning::materi');
    $routes->post('materi/store', 'ELearning::materi_store');
    $routes->get('materi/delete/(:any)', 'ELearning::materi_delete/$1');
    $routes->get('tugas', 'ELearning::tugas');
    $routes->post('tugas/store', 'ELearning::tugas_store');
    $routes->post('tugas/submit', 'ELearning::tugas_submit');
});
