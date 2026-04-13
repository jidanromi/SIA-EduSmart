<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicTables extends Migration
{
    public function up()
    {
        // Table Jadwal
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'guru_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'mapel_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'hari' => ['type' => 'VARCHAR', 'constraint' => 20],
            'jam_mulai' => ['type' => 'TIME'],
            'jam_selesai' => ['type' => 'TIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('jadwal');

        // Table Absensi
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'siswa_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kelas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal' => ['type' => 'DATE'],
            'status' => ['type' => 'VARCHAR', 'constraint' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('absensi');

        // Table Nilai
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'siswa_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'mapel_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tugas' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'uts' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'uas' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'nilai_akhir' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('nilai');
    }

    public function down()
    {
        $this->forge->dropTable('jadwal');
        $this->forge->dropTable('absensi');
        $this->forge->dropTable('nilai');
    }
}
