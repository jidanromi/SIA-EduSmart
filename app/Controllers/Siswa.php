<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Siswa extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard');
        }

        $siswaModel = new \App\Models\SiswaModel();
        $kelasModel = new \App\Models\KelasModel();
        
        $kelas_id = $this->request->getGet('kelas_id');
        $keyword  = $this->request->getGet('keyword');

        $builder = $siswaModel->select('siswa.*, kelas.nama_kelas')
                              ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');

        if ($kelas_id) {
            $builder->where('siswa.kelas_id', $kelas_id);
        }

        if ($keyword) {
            $builder->groupStart()
                    ->like('siswa.nama', $keyword)
                    ->orLike('siswa.nis', $keyword)
                    ->groupEnd();
        }

        $data = [
            'title'    => 'Data Siswa',
            'siswa'    => $builder->findAll(),
            'kelas'    => $kelasModel->findAll(),
            'kelas_id' => $kelas_id,
            'keyword'  => $keyword
        ];

        return view('siswa/index', $data);
    }

    public function create()
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $siswaModel = new \App\Models\SiswaModel();
        $lastSiswa = $siswaModel->like('nis', '10', 'after')->orderBy('nis', 'DESC')->first();
        
        $nextNis = $lastSiswa ? intval($lastSiswa['nis']) + 1 : 1001;

        $kelasModel = new \App\Models\KelasModel();
        return view('siswa/create', [
            'title' => 'Tambah Siswa',
            'kelas' => $kelasModel->findAll(),
            'nextNis' => $nextNis
        ]);
    }

    public function store()
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $userModel = new \App\Models\UserModel();
        $siswaModel = new \App\Models\SiswaModel();

        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        
        $exists = $userModel->where('username', $username)->orWhere('email', $email)->first();
        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Username atau Email sudah terdaftar!');
        }

        $userData = [
            'username' => $username,
            'password' => $this->request->getPost('password'),
            'email'    => $email,
            'role'     => 'siswa',
        ];

        $userId = $userModel->insert($userData);

        $siswaData = [
            'user_id'  => $userId,
            'nis'      => $this->request->getPost('nis'),
            'nama'     => $this->request->getPost('nama'),
            'kelas_id' => $this->request->getPost('kelas_id'),
            'alamat'   => $this->request->getPost('alamat'),
        ];

        $siswaModel->insert($siswaData);

        return redirect()->to('/siswa')->with('success', 'Data Siswa berhasil disimpan');
    }

    public function edit($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $siswaModel = new \App\Models\SiswaModel();
        $kelasModel = new \App\Models\KelasModel();
        $data = [
            'title' => 'Edit Siswa',
            'kelas' => $kelasModel->findAll(),
            'siswa' => $siswaModel->select('siswa.*, users.username, users.email')
                                  ->join('users', 'users.id = siswa.user_id')
                                  ->find($id)
        ];
        return view('siswa/edit', $data);
    }

    public function update($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $siswaModel = new \App\Models\SiswaModel();
        $db = \Config\Database::connect();
        
        $siswa = $siswaModel->find($id);
        if (!$siswa) {
            return redirect()->to('/siswa')->with('error', 'Data tidak ditemukan');
        }
        
        $userData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->request->getPost('password')) {
            $userData['password'] = $this->request->getPost('password');
        }

        // Update tabel users
        $db->table('users')->where('id', $siswa['user_id'])->update($userData);

        // Update tabel siswa
        $siswaModel->update($id, [
            'nama'     => $this->request->getPost('nama'),
            'alamat'   => $this->request->getPost('alamat'),
            'kelas_id' => $this->request->getPost('kelas_id')
        ]);

        return redirect()->to('/siswa')->with('success', 'Data Siswa berhasil diperbarui');
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $siswaModel = new \App\Models\SiswaModel();
        $userModel = new \App\Models\UserModel();
        
        $siswa = $siswaModel->find($id);
        if ($siswa) {
            $userModel->delete($siswa['user_id']);
            $siswaModel->delete($id);
        }
        
        return redirect()->to('/siswa')->with('info', 'Data Siswa berhasil dihapus');
    }
}
