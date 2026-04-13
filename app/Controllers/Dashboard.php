<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        $db = \Config\Database::connect();
        $role = session()->get('role');
        $user_id = session()->get('user_id');

        if ($role == 'siswa') {
            // Data khusus Siswa
            $siswa = $db->table('siswa')->where('user_id', $user_id)->get()->getRowArray();
            $siswa_id = $siswa['id'] ?? 0;
            $kelas_id = $siswa['kelas_id'] ?? 0;

            // Hitung Absensi
            $absensi = $db->table('absensi')->where('siswa_id', $siswa_id)->get()->getResultArray();
            $total_hadir = 0;
            foreach($absensi as $a) if($a['status'] == 'H') $total_hadir++;

            // Ambil Jadwal Hari Ini
            $hari_ini = date('l'); // Sunday, Monday...
            $hari_map = [
                'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
            ];
            $hari_indo = $hari_map[$hari_ini] ?? 'Senin';

            $jadwal = $db->table('jadwal')
                        ->join('mapel', 'mapel.id = jadwal.mapel_id')
                        ->where('kelas_id', $kelas_id)
                        ->where('hari', $hari_indo)
                        ->orderBy('jam_mulai', 'ASC')
                        ->get()->getResultArray();

            // Quotes Motivasi
            $quotes = [
                "Pendidikan adalah senjata paling mematikan di dunia, karena dengan pendidikan, kamu bisa mengubah dunia. - Nelson Mandela",
                "Hiduplah seolah kamu akan mati besok. Belajarlah seolah kamu akan hidup selamanya. - Mahatma Gandhi",
                "Masa depan adalah milik mereka yang percaya pada keindahan mimpi mereka. - Eleanor Roosevelt",
                "Investasi dalam pengetahuan membuahkan bunga terbaik. - Benjamin Franklin",
                "Jenius adalah 1% inspirasi dan 99% keringat. - Thomas Edison",
                "Jangan berhenti belajar karena hidup tidak pernah berhenti mengajar.",
                "Sukses adalah jumlah dari upaya kecil, yang diulangi hari demi hari. - Robert Collier"
            ];

            $data = [
                'title' => 'Dashboard Siswa',
                'role' => 'siswa',
                'user' => $siswa,
                'total_hadir' => $total_hadir,
                'total_pelajaran' => count($jadwal),
                'jadwal_hari_ini' => $jadwal,
                'quote' => $quotes[array_rand($quotes)],
                'pengumuman' => $this->getPengumumanJson(),
                'urgent' => $this->getLatestUrgent()
            ];
        } else {
            // Data Admin/Guru (Original)
            $guruModel = new \App\Models\GuruModel();
            $siswaModel = new \App\Models\SiswaModel();
            $kelasModel = new \App\Models\KelasModel();
            $mapelModel = new \App\Models\MapelModel();

            $data = [
                'title' => 'Dashboard',
                'role' => $role,
                'count_guru' => $guruModel->countAll(),
                'count_siswa' => $siswaModel->countAll(),
                'count_kelas' => $kelasModel->countAll(),
                'count_mapel' => $mapelModel->countAll(),
                'pengumuman' => $this->getPengumumanJson(),
                'urgent' => $this->getLatestUrgent()
            ];
        }

        return view('dashboard', $data);
    }

    private function getPengumumanJson()
    {
        $path = WRITEPATH . 'data/pengumuman.json';
        if (!file_exists($path)) return [];
        $data = json_decode(file_get_contents($path), true) ?: [];
        usort($data, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        return $data;
    }

    private function getLatestUrgent()
    {
        $path = WRITEPATH . 'data/pengumuman.json';
        if (!file_exists($path)) return null;
        $data = json_decode(file_get_contents($path), true) ?: [];
        
        // Find latest where is_urgent is true
        $urgent = array_filter($data, fn($p) => isset($p['is_urgent']) && $p['is_urgent'] === true);
        if (empty($urgent)) return null;
        
        usort($urgent, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        return $urgent[0];
    }
}
