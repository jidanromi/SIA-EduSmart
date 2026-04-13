<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ELearning extends BaseController
{
    private $materiPath;
    private $tugasPath;
    private $jawabanPath;

    public function __construct()
    {
        $this->materiPath = WRITEPATH . 'data/materi.json';
        $this->tugasPath = WRITEPATH . 'data/tugas.json';
        $this->jawabanPath = WRITEPATH . 'data/tugas_jawaban.json';
        
        if (!is_dir(WRITEPATH . 'data')) mkdir(WRITEPATH . 'data', 0777, true);
        if (!file_exists($this->materiPath)) file_put_contents($this->materiPath, json_encode([]));
        if (!file_exists($this->tugasPath)) file_put_contents($this->tugasPath, json_encode([]));
        if (!file_exists($this->jawabanPath)) file_put_contents($this->jawabanPath, json_encode([]));
    }

    // --- MATERI MODULE ---
    public function materi()
    {
        $data = json_decode(file_get_contents($this->materiPath), true) ?: [];
        return view('elearning/materi_index', [
            'title' => 'Materi Pelajaran',
            'materi' => $data
        ]);
    }

    public function materi_store()
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->back();

        $file = $this->request->getFile('file_materi');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/materi', $newName);

            $data = json_decode(file_get_contents($this->materiPath), true) ?: [];
            $data[] = [
                'id' => uniqid(),
                'judul' => $this->request->getPost('judul'),
                'mapel' => $this->request->getPost('mapel'),
                'file' => $newName,
                'uploader' => session()->get('username'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            file_put_contents($this->materiPath, json_encode($data, JSON_PRETTY_PRINT));
        }

        return redirect()->to('/elearning/materi')->with('success', 'Materi berhasil diunggah');
    }

    public function materi_delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->back();
        
        $data = json_decode(file_get_contents($this->materiPath), true) ?: [];
        foreach($data as $key => $m) {
            if($m['id'] === $id) {
                if(file_exists(FCPATH . 'uploads/materi/' . $m['file'])) {
                    unlink(FCPATH . 'uploads/materi/' . $m['file']);
                }
                unset($data[$key]);
                break;
            }
        }
        file_put_contents($this->materiPath, json_encode(array_values($data), JSON_PRETTY_PRINT));
        return redirect()->to('/elearning/materi')->with('success', 'Materi dihapus');
    }

    // --- TUGAS MODULE ---
    public function tugas()
    {
        $tugas = json_decode(file_get_contents($this->tugasPath), true) ?: [];
        $jawaban = json_decode(file_get_contents($this->jawabanPath), true) ?: [];
        
        return view('elearning/tugas_index', [
            'title' => 'Tugas Siswa',
            'tugas' => $tugas,
            'jawaban' => $jawaban
        ]);
    }

    public function tugas_store()
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) return redirect()->back();

        $data = json_decode(file_get_contents($this->tugasPath), true) ?: [];
        $data[] = [
            'id' => uniqid(),
            'judul' => $this->request->getPost('judul'),
            'mapel' => $this->request->getPost('mapel'),
            'deadline' => $this->request->getPost('deadline'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        file_put_contents($this->tugasPath, json_encode($data, JSON_PRETTY_PRINT));

        return redirect()->to('/elearning/tugas')->with('success', 'Tugas berhasil dibuat');
    }

    public function tugas_submit()
    {
        if (session()->get('role') !== 'siswa') return redirect()->back();

        $file = $this->request->getFile('file_jawaban');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/tugas', $newName);

            $data = json_decode(file_get_contents($this->jawabanPath), true) ?: [];
            
            // Check if already submitted
            $tugas_id = $this->request->getPost('tugas_id');
            $user_id = session()->get('user_id');
            
            $data[] = [
                'id' => uniqid(),
                'tugas_id' => $tugas_id,
                'user_id' => $user_id,
                'username' => session()->get('username'),
                'file' => $newName,
                'submitted_at' => date('Y-m-d H:i:s')
            ];
            file_put_contents($this->jawabanPath, json_encode($data, JSON_PRETTY_PRINT));
        }

        return redirect()->to('/elearning/tugas')->with('success', 'Jawaban tugas berhasil dikirim');
    }
}
