<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Reports extends BaseController
{
    public function raport()
    {
        $role = session()->get('role');
        $userId = session()->get('user_id');

        $siswaModel = new \App\Models\SiswaModel();
        $nilaiModel = new \App\Models\NilaiModel();

        if ($role == 'siswa') {
            $siswa = $siswaModel->where('user_id', $userId)->first();
            $data = [
                'title' => 'Raport Saya',
                'siswa' => $siswa,
                'nilai' => $nilaiModel->select('nilai.*, mapel.nama_mapel')
                                      ->join('mapel', 'mapel.id = nilai.mapel_id')
                                      ->where('siswa_id', $siswa['id'])
                                      ->findAll(),
            ];
            return view('reports/raport_siswa', $data);
        } else {
            $data = [
                'title' => 'Cetak Raport',
                'siswa_list' => $siswaModel->findAll(),
            ];
            return view('reports/raport_list', $data);
        }
    }
}
