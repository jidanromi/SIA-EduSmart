<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class AnnouncementCell extends Cell
{
    public function render(): string
    {
        $path = WRITEPATH . 'data/pengumuman.json';
        $data = [];
        if (file_exists($path)) {
            $data = json_decode(file_get_contents($path), true) ?: [];
            usort($data, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        }
        
        return $this->view('announcement', [
            'pengumuman' => $data,
            'count' => count($data)
        ]);
    }
}
