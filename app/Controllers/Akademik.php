<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Akademik extends BaseController
{
    public function kelas()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');
        $db = \Config\Database::connect();
        $kelas = $db->table('kelas')
                    ->select('kelas.*, guru.nama as nama_guru')
                    ->join('guru', 'guru.id = kelas.wali_guru_id', 'left')
                    ->orderBy('kelas.nama_kelas', 'ASC')
                    ->get()->getResultArray();

        $data = [
            'title' => 'Data Kelas',
            'kelas' => $kelas,
        ];
        return view('akademik/kelas_index', $data);
    }

    public function kelas_create()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $guruModel = new \App\Models\GuruModel();
        return view('akademik/kelas_create', [
            'title' => 'Tambah Kelas',
            'guru'  => $guruModel->findAll()
        ]);
    }

    public function kelas_store()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $kelasModel = new \App\Models\KelasModel();
        
        $nama_kelas = $this->request->getPost('nama_kelas');
        $existing = $kelasModel->where('nama_kelas', $nama_kelas)->first();
        
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Kelas ' . $nama_kelas . ' sudah ada dalam sistem!');
        }

        $kelasModel->insert([
            'nama_kelas'      => $nama_kelas,
            'wali_guru_id'   => $this->request->getPost('wali_guru_id') ?: null
        ]);
        return redirect()->to('/akademik/kelas')->with('success', 'Kelas berhasil ditambah');
    }

    public function kelas_edit($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $kelasModel = new \App\Models\KelasModel();
        $guruModel = new \App\Models\GuruModel();
        return view('akademik/kelas_edit', [
            'title' => 'Edit Kelas',
            'kelas' => $kelasModel->find($id),
            'guru'  => $guruModel->findAll()
        ]);
    }

    public function kelas_update($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $kelasModel = new \App\Models\KelasModel();
        $kelasModel->update($id, [
            'nama_kelas'      => $this->request->getPost('nama_kelas'),
            'wali_guru_id'   => $this->request->getPost('wali_guru_id') ?: null
        ]);
        return redirect()->to('/akademik/kelas')->with('success', 'Kelas berhasil diperbarui');
    }

    public function kelas_delete($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $kelasModel = new \App\Models\KelasModel();
        $kelasModel->delete($id);
        return redirect()->to('/akademik/kelas')->with('info', 'Kelas berhasil dihapus');
    }

    public function mapel()
    {
        $mapelModel = new \App\Models\MapelModel();
        $data = [
            'title' => 'Mata Pelajaran',
            'mapel' => $mapelModel->findAll(),
        ];
        return view('akademik/mapel_index', $data);
    }

    public function mapel_create()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        return view('akademik/mapel_create', ['title' => 'Tambah Mata Pelajaran']);
    }

    public function mapel_store()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $mapelModel = new \App\Models\MapelModel();
        
        $nama_mapel = $this->request->getPost('nama_mapel');
        $existing = $mapelModel->where('nama_mapel', $nama_mapel)->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Mata Pelajaran ' . $nama_mapel . ' sudah ada!');
        }

        $mapelModel->insert([
            'nama_mapel' => $nama_mapel
        ]);
        return redirect()->to('/akademik/mapel')->with('success', 'Mata Pelajaran berhasil ditambah');
    }

    public function mapel_delete($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $mapelModel = new \App\Models\MapelModel();
        $mapelModel->delete($id);
        return redirect()->to('/akademik/mapel')->with('info', 'Mata Pelajaran berhasil dihapus');
    }

    public function jadwal()
    {
        $db = \Config\Database::connect();
        $jadwal = $db->table('jadwal')
                     ->select('jadwal.*, mapel.nama_mapel, kelas.nama_kelas, guru.nama as nama_guru')
                     ->join('mapel', 'mapel.id = jadwal.mapel_id', 'left')
                     ->join('kelas', 'kelas.id = jadwal.kelas_id', 'left')
                     ->join('guru', 'guru.id = jadwal.guru_id', 'left')
                     ->orderBy('jadwal.hari', 'ASC')
                     ->get()->getResultArray();

        return view('akademik/jadwal_index', [
            'title'  => 'Jadwal Pelajaran',
            'jadwal' => $jadwal
        ]);
    }

    public function jadwal_create()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        return view('akademik/jadwal_create', [
            'title' => 'Tambah Jadwal',
            'kelas' => $db->table('kelas')->get()->getResultArray(),
            'mapel' => $db->table('mapel')->get()->getResultArray(),
            'guru'  => $db->table('guru')->get()->getResultArray(),
        ]);
    }

    public function jadwal_store()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        
        $mapel_id = $this->request->getPost('mapel_id');
        
        // Handle Mapel Lainnya (Manual Input)
        if ($mapel_id === 'other') {
            $nama_baru = $this->request->getPost('mapel_lainnya');
            
            // Cek apakah sudah ada (mencegah duplikat)
            $existing = $db->table('mapel')->where('nama_mapel', $nama_baru)->get()->getRowArray();
            
            if ($existing) {
                $mapel_id = $existing['id'];
            } else {
                $db->table('mapel')->insert(['nama_mapel' => $nama_baru]);
                $mapel_id = $db->insertID();
            }
        }

        $db->table('jadwal')->insert([
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'mapel_id'    => $mapel_id,
            'kelas_id'    => $this->request->getPost('kelas_id') ?: null,
            'guru_id'     => $this->request->getPost('guru_id') ?: null,
        ]);
        return redirect()->to('/akademik/jadwal')->with('success', 'Jadwal baru berhasil disimpan');
    }

    public function jadwal_delete($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        $db->table('jadwal')->where('id', $id)->delete();
        return redirect()->to('/akademik/jadwal')->with('info', 'Jadwal berhasil dihapus');
    }

    public function jadwal_edit($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        return view('akademik/jadwal_edit', [
            'title'  => 'Edit Jadwal',
            'jadwal' => $db->table('jadwal')->where('id', $id)->get()->getRowArray(),
            'kelas'  => $db->table('kelas')->get()->getResultArray(),
            'mapel'  => $db->table('mapel')->get()->getResultArray(),
            'guru'   => $db->table('guru')->get()->getResultArray(),
        ]);
    }

    public function jadwal_update($id)
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        
        $mapel_id = $this->request->getPost('mapel_id');
        
        // Handle Mapel Lainnya (Manual Input)
        if ($mapel_id === 'other') {
            $nama_baru = $this->request->getPost('mapel_lainnya');
            
            // Cek apakah sudah ada (mencegah duplikat)
            $existing = $db->table('mapel')->where('nama_mapel', $nama_baru)->get()->getRowArray();
            
            if ($existing) {
                $mapel_id = $existing['id'];
            } else {
                $db->table('mapel')->insert(['nama_mapel' => $nama_baru]);
                $mapel_id = $db->insertID();
            }
        }

        $db->table('jadwal')->where('id', $id)->update([
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'mapel_id'    => $mapel_id,
            'kelas_id'    => $this->request->getPost('kelas_id') ?: null,
            'guru_id'     => $this->request->getPost('guru_id') ?: null,
        ]);
        return redirect()->to('/akademik/jadwal')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function nilai()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        $nilai = $db->table('nilai')
                    ->select('nilai.*, siswa.nama as nama_siswa, mapel.nama_mapel')
                    ->join('siswa', 'siswa.id = nilai.siswa_id', 'left')
                    ->join('mapel', 'mapel.id = nilai.mapel_id', 'left')
                    ->get()->getResultArray();

        return view('akademik/nilai_index', [
            'title' => 'Input Nilai Siswa',
            'nilai' => $nilai
        ]);
    }

    public function nilai_create()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        return view('akademik/nilai_create', [
            'title' => 'Tambah Nilai',
            'siswa' => $db->table('siswa')->get()->getResultArray(),
            'mapel' => $db->table('mapel')->get()->getResultArray(),
        ]);
    }

    public function nilai_store()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        $tugas = $this->request->getPost('tugas');
        $uts = $this->request->getPost('uts');
        $uas = $this->request->getPost('uas');
        
        // Rumus Nilai Akhir: (Tugas*30% + UTS*30% + UAS*40%)
        $nilai_akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

        $db->table('nilai')->insert([
            'siswa_id'    => $this->request->getPost('siswa_id'),
            'mapel_id'    => $this->request->getPost('mapel_id'),
            'tugas'       => $tugas,
            'uts'         => $uts,
            'uas'         => $uas,
            'nilai_akhir' => $nilai_akhir,
        ]);

        return redirect()->to('/akademik/nilai')->with('success', 'Nilai berhasil disimpan');
    }

    public function raport()
    {
        $db = \Config\Database::connect();
        $query = $db->table('siswa')
                    ->select('siswa.*, kelas.nama_kelas')
                    ->join('kelas', 'kelas.id = siswa.kelas_id');

        // Jika yang login adalah SISWA, hanya tampilkan data dirinya sendiri
        if (session()->get('role') == 'siswa') {
            $query->where('siswa.user_id', session()->get('user_id'));
        }

        $siswa = $query->get()->getResultArray();

        return view('akademik/raport_index', [
            'title' => 'Cetak Raport Siswa',
            'siswa' => $siswa
        ]);
    }

    public function raport_print($siswa_id)
    {
        $db = \Config\Database::connect();
        
        // Proteksi Tambahan: Jika SISWA, pastikan dia hanya bisa buka rapotnya sendiri
        if (session()->get('role') == 'siswa') {
            $check = $db->table('siswa')
                        ->where('id', $siswa_id)
                        ->where('user_id', session()->get('user_id'))
                        ->countAllResults();
            if ($check == 0) {
                return redirect()->to('/akademik/raport')->with('error', 'Akses ditolak!');
            }
        }

        // Data Siswa
        $siswa = $db->table('siswa')
                    ->select('siswa.*, kelas.nama_kelas, guru.nama as wali_kelas')
                    ->join('kelas', 'kelas.id = siswa.kelas_id')
                    ->join('guru', 'guru.id = kelas.wali_guru_id', 'left')
                    ->where('siswa.id', $siswa_id)
                    ->get()->getRowArray();

        // Data Nilai
        $nilai = $db->table('nilai')
                    ->select('nilai.*, mapel.nama_mapel')
                    ->join('mapel', 'mapel.id = nilai.mapel_id')
                    ->where('siswa_id', $siswa_id)
                    ->get()->getResultArray();

        // Data Absensi
        $absen_hadir = $db->table('absensi')->where(['siswa_id' => $siswa_id, 'status' => 'H'])->countAllResults();
        $absen_sakit = $db->table('absensi')->where(['siswa_id' => $siswa_id, 'status' => 'S'])->countAllResults();
        $absen_izin  = $db->table('absensi')->where(['siswa_id' => $siswa_id, 'status' => 'I'])->countAllResults();
        $absen_alpa  = $db->table('absensi')->where(['siswa_id' => $siswa_id, 'status' => 'A'])->countAllResults();

        return view('akademik/raport_print', [
            'title'  => 'Raport - ' . $siswa['nama'],
            'siswa'  => $siswa,
            'nilai'  => $nilai,
            'absensi' => [
                'H' => $absen_hadir,
                'S' => $absen_sakit,
                'I' => $absen_izin,
                'A' => $absen_alpa
            ]
        ]);
    }


    public function absensi()
    {
        $db = \Config\Database::connect();
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $kelas_id = $this->request->getGet('kelas_id');
        
        $builder = $db->table('absensi')
                      ->select('absensi.*, siswa.nama as nama_siswa, kelas.nama_kelas')
                      ->join('siswa', 'siswa.id = absensi.siswa_id', 'left')
                      ->join('kelas', 'kelas.id = absensi.kelas_id', 'left')
                      ->where('absensi.tanggal', $tanggal);
        
        if ($kelas_id) {
            $builder->where('absensi.kelas_id', $kelas_id);
        }

        // Jika SISWA, hanya tampilkan absen dirinya sendiri
        if (session()->get('role') == 'siswa') {
            $builder->where('siswa.user_id', session()->get('user_id'));
        }

        $absensi = $builder->orderBy('siswa.nama', 'ASC')
                           ->get()->getResultArray();

        return view('akademik/absensi_index', [
            'title'   => 'Absensi Siswa',
            'absensi' => $absensi,
            'tanggal' => $tanggal,
            'kelas_id' => $kelas_id,
            'kelas'   => $db->table('kelas')->get()->getResultArray()
        ]);
    }

    public function absensi_create()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        
        $data = [
            'title' => 'Input Absensi',
            'kelas' => $db->table('kelas')->get()->getResultArray(),
            'siswa' => [],
            'selected_kelas' => $kelas_id
        ];

        if ($kelas_id) {
            $data['siswa'] = $db->table('siswa')->where('kelas_id', $kelas_id)->get()->getResultArray();
        }

        return view('akademik/absensi_create', $data);
    }

    public function absensi_store()
    {
        if (session()->get('role') == 'siswa') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $db = \Config\Database::connect();
        $tanggal = $this->request->getPost('tanggal');
        $kelas_id = $this->request->getPost('kelas_id');
        $statuses = $this->request->getPost('status'); // Array: [siswa_id => status]

        if ($statuses && $kelas_id) {
            foreach ($statuses as $siswa_id => $status) {
                // Cek apakah sudah ada absen untuk siswa ini di tanggal ini
                $exists = $db->table('absensi')
                             ->where('siswa_id', $siswa_id)
                             ->where('tanggal', $tanggal)
                             ->countAllResults();

                if ($exists > 0) {
                    $db->table('absensi')
                       ->where('siswa_id', $siswa_id)
                       ->where('tanggal', $tanggal)
                       ->update([
                            'status'   => $status, 
                            'kelas_id' => $kelas_id
                       ]);
                } else {
                    $db->table('absensi')->insert([
                        'siswa_id' => $siswa_id,
                        'kelas_id' => $kelas_id,
                        'tanggal'  => $tanggal,
                        'status'   => $status
                    ]);
                }
            }
        }
        
        return redirect()->to('/akademik/absensi?tanggal='.$tanggal)->with('success', 'Absensi berhasil disimpan');
    }
}
