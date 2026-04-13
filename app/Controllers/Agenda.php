<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Agenda extends BaseController
{
    private $jsonPath;

    public function __construct()
    {
        $this->jsonPath = WRITEPATH . 'data/agenda.json';
        if (!is_dir(WRITEPATH . 'data')) {
            mkdir(WRITEPATH . 'data', 0777, true);
        }
        if (!file_exists($this->jsonPath)) {
            file_put_contents($this->jsonPath, json_encode([]));
        }
    }

    public function index()
    {
        return view('agenda/index', [
            'title' => 'Agenda Sekolah'
        ]);
    }

    public function get_events()
    {
        $data = json_decode(file_get_contents($this->jsonPath), true) ?: [];
        return $this->response->setJSON($data);
    }

    public function store()
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak']);
        }

        $data = json_decode(file_get_contents($this->jsonPath), true) ?: [];
        
        $newEvent = [
            'id' => uniqid(),
            'title' => $this->request->getPost('title'),
            'start' => $this->request->getPost('start'),
            'end' => $this->request->getPost('end'),
            'description' => $this->request->getPost('description'),
            'color' => $this->request->getPost('color') ?: '#6366f1',
            'allDay' => $this->request->getPost('allDay') === 'true'
        ];

        $data[] = $newEvent;
        file_put_contents($this->jsonPath, json_encode($data, JSON_PRETTY_PRINT));

        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'guru'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak']);
        }

        $data = json_decode(file_get_contents($this->jsonPath), true) ?: [];
        $data = array_values(array_filter($data, fn($item) => $item['id'] !== $id));
        
        file_put_contents($this->jsonPath, json_encode($data, JSON_PRETTY_PRINT));

        return $this->response->setJSON(['status' => 'success']);
    }
}
