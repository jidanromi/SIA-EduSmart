<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pengumuman extends BaseController
{
    private $filePath = WRITEPATH . 'data/pengumuman.json';

    private function getData()
    {
        if (!file_exists($this->filePath)) {
            return [];
        }
        $json = file_get_contents($this->filePath);
        return json_decode($json, true) ?: [];
    }

    private function saveData($data)
    {
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $data = $this->getData();
        // Sort by created_at DESC
        usort($data, function($a, $b) {
            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });

        return view('pengumuman/index', [
            'title' => 'Manajemen Pengumuman',
            'pengumuman' => $data
        ]);
    }

    public function create()
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        return view('pengumuman/form', [
            'title' => 'Tambah Pengumuman'
        ]);
    }

    public function store()
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $data = $this->getData();
        $newId = count($data) > 0 ? max(array_column($data, 'id')) + 1 : 1;

        $newAnnouncement = [
            'id' => $newId,
            'judul' => $this->request->getPost('judul'),
            'isi'   => $this->request->getPost('isi'),
            'is_urgent' => $this->request->getPost('is_urgent') == '1',
            'created_at' => $this->request->getPost('tanggal') . ' ' . date('H:i:s')
        ];

        $data[] = $newAnnouncement;
        $this->saveData($data);

        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil diterbitkan');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $data = $this->getData();
        $announcement = null;
        foreach($data as $p) {
            if($p['id'] == $id) {
                $announcement = $p;
                break;
            }
        }

        return view('pengumuman/form', [
            'title' => 'Edit Pengumuman',
            'pengumuman' => $announcement
        ]);
    }

    public function update($id)
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $data = $this->getData();
        foreach($data as $key => $p) {
            if($p['id'] == $id) {
                $data[$key]['judul'] = $this->request->getPost('judul');
                $data[$key]['isi'] = $this->request->getPost('isi');
                $data[$key]['is_urgent'] = $this->request->getPost('is_urgent') == '1';
                $data[$key]['created_at'] = $this->request->getPost('tanggal') . ' ' . date('H:i:s');
                break;
            }
        }

        $this->saveData($data);

        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil diperbarui');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in') || !in_array(session()->get('role'), ['admin', 'guru'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $data = $this->getData();
        $newData = array_filter($data, function($p) use ($id) {
            return $p['id'] != $id;
        });

        $this->saveData(array_values($newData));

        return redirect()->to('/pengumuman')->with('success', 'Pengumuman berhasil dihapus');
    }
}
