<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $userModel = new \App\Models\UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && $password == $user['password']) {
            $sessionData = [
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'role'      => $user['role'],
                'foto'      => $user['foto'],
                'logged_in' => true,
            ];
            session()->set($sessionData);
            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Username atau Password salah');
        }
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'username', 'role', 'logged_in']);
        $session->destroy();
        return redirect()->to('/auth');
    }
}
