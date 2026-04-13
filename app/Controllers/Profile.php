<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SiswaModel;
use App\Models\GuruModel;

class Profile extends BaseController
{
    protected $userModel;
    protected $siswaModel;
    protected $guruModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new GuruModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/auth');

        $user_id = session()->get('user_id');
        $role = session()->get('role');
        
        $db = \Config\Database::connect();
        $profile = null;

        if ($role == 'siswa') {
            $profile = $this->siswaModel->where('user_id', $user_id)->first();
        } elseif ($role == 'guru') {
            $profile = $this->guruModel->where('user_id', $user_id)->first();
        }

        $user = $this->userModel->find($user_id);

        return view('profile/index', [
            'title' => 'Profil Saya',
            'user' => $user,
            'profile' => $profile,
            'role' => $role
        ]);
    }

    public function update()
    {
        if (!session()->get('logged_in')) return redirect()->to('/auth');

        $user_id = session()->get('user_id');
        $role = session()->get('role');

        $userData = [
            'email' => $this->request->getPost('email'),
        ];

        // Handle File Upload
        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/profile', $newName);
            
            // Delete old photo if exists
            $oldUser = $this->userModel->find($user_id);
            if ($oldUser['foto'] && file_exists(FCPATH . 'uploads/profile/' . $oldUser['foto'])) {
                unlink(FCPATH . 'uploads/profile/' . $oldUser['foto']);
            }
            
            $userData['foto'] = $newName;
            session()->set('foto', $newName);
        }

        $this->userModel->update($user_id, $userData);

        if ($role == 'siswa') {
            $siswa = $this->siswaModel->where('user_id', $user_id)->first();
            if ($siswa) {
                $this->siswaModel->update($siswa['id'], [
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat')
                ]);
            }
        } elseif ($role == 'guru') {
            $guru = $this->guruModel->where('user_id', $user_id)->first();
            if ($guru) {
                $this->guruModel->update($guru['id'], [
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat')
                ]);
            }
        }

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui');
    }

    public function settings()
    {
        if (!session()->get('logged_in')) return redirect()->to('/auth');

        return view('profile/settings', [
            'title' => 'Pengaturan Akun'
        ]);
    }

    public function password_update()
    {
        if (!session()->get('logged_in')) return redirect()->to('/auth');

        $user_id = session()->get('user_id');
        $new_password = $this->request->getPost('new_password');
        $confirm_password = $this->request->getPost('confirm_password');

        if ($new_password !== $confirm_password) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok');
        }

        $this->userModel->update($user_id, [
            'password' => $new_password // Model usually has validation/hashing in beforeInsert/beforeUpdate
        ]);

        return redirect()->to('/profile/settings')->with('success', 'Password berhasil diubah');
    }
}
