<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Guru extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $mapel_id = $this->request->getGet('mapel_id');
        $keyword  = $this->request->getGet('keyword');

        $builder = $db->table('guru')
                      ->select('guru.*, mapel.nama_mapel')
                      ->join('mapel', 'mapel.id = guru.mapel_id', 'left');

        if ($mapel_id) {
            $builder->where('guru.mapel_id', $mapel_id);
        }

        if ($keyword) {
            $builder->groupStart()
                    ->like('guru.nama', $keyword)
                    ->orLike('guru.nip', $keyword)
                    ->groupEnd();
        }

        $guru = $builder->get()->getResultArray();

        $data = [
            'title'    => 'Data Guru',
            'guru'     => $guru,
            'mapel'    => $db->table('mapel')->get()->getResultArray(),
            'mapel_id' => $mapel_id,
            'keyword'  => $keyword
        ];

        return view('guru/index', $data);
    }

    public function create()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $guruModel = new \App\Models\GuruModel();
        $mapelModel = new \App\Models\MapelModel();
        
        $lastGuru = $guruModel->like('nip', '11', 'after')->orderBy('nip', 'DESC')->first();
        $nextNip = $lastGuru ? intval($lastGuru['nip']) + 1 : 1101;

        return view('guru/create', [
            'title' => 'Tambah Guru',
            'nextNip' => $nextNip,
            'mapel' => $mapelModel->findAll()
        ]);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $userModel = new \App\Models\UserModel();
        $guruModel = new \App\Models\GuruModel();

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
            'role'     => 'guru',
        ];

        $userId = $userModel->insert($userData);

        $guruData = [
            'user_id'  => $userId,
            'nip'      => $this->request->getPost('nip'),
            'nama'     => $this->request->getPost('nama'),
            'alamat'   => $this->request->getPost('alamat'),
            'mapel_id' => $this->request->getPost('mapel_id') ?: null,
        ];

        $guruModel->insert($guruData);

        return redirect()->to('/guru')->with('success', 'Data Guru berhasil disimpan');
    }

    public function edit($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $guruModel = new \App\Models\GuruModel();
        $mapelModel = new \App\Models\MapelModel();
        $data = [
            'title' => 'Edit Guru',
            'guru'  => $guruModel->select('guru.*, users.username, users.email')
                                 ->join('users', 'users.id = guru.user_id')
                                 ->find($id),
            'mapel' => $mapelModel->findAll()
        ];
        return view('guru/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $guruModel = new \App\Models\GuruModel();
        $db = \Config\Database::connect();
        
        $guru = $guruModel->find($id);
        if (!$guru) {
            return redirect()->to('/guru')->with('error', 'Data tidak ditemukan');
        }
        
        $userData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->request->getPost('password')) {
            $userData['password'] = $this->request->getPost('password');
        }

        // Update tabel users menggunakan Query Builder untuk kestabilan
        $db->table('users')->where('id', $guru['user_id'])->update($userData);

        // Update tabel guru
        $guruModel->update($id, [
            'nama'     => $this->request->getPost('nama'),
            'alamat'   => $this->request->getPost('alamat'),
            'mapel_id' => $this->request->getPost('mapel_id') ?: null
        ]);

        return redirect()->to('/guru')->with('success', 'Data Guru berhasil diperbarui');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        $guruModel = new \App\Models\GuruModel();
        $userModel = new \App\Models\UserModel();
        $db = \Config\Database::connect();
        
        $guru = $guruModel->find($id);
        if ($guru) {
            // Set wali_guru_id ke NULL di tabel kelas sebelum hapus guru
            $db->table('kelas')->where('wali_guru_id', $id)->update(['wali_guru_id' => null]);
            
            // Set guru_id ke NULL di tabel jadwal sebelum hapus guru
            $db->table('jadwal')->where('guru_id', $id)->update(['guru_id' => null]);

            // Hapus data guru dan user terkait
            $guruModel->delete($id);
            $userModel->delete($guru['user_id']);
        }
        
        return redirect()->to('/guru')->with('success', 'Data Guru berhasil dihapus');
    }
}
