<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        $userModel = new \App\Models\UserModel();
        $userModel->insert([
            'username' => 'admin',
            'password' => 'admin123',
            'email'    => 'admin@school.com',
            'role'     => 'admin'
        ]);

        $kelasModel = new \App\Models\KelasModel();
        $kelasModel->insert(['nama_kelas' => 'X-IPA-1']);
        $kelasModel->insert(['nama_kelas' => 'X-IPA-2']);

        $mapelModel = new \App\Models\MapelModel();
        $mapelModel->insert(['nama_mapel' => 'Matematika']);
        $mapelModel->insert(['nama_mapel' => 'Bahasa Indonesia']);
    }
}
