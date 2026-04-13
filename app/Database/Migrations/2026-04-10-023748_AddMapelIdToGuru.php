<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMapelIdToGuru extends Migration
{
    public function up()
    {
        $this->forge->addColumn('guru', [
            'mapel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true, // CI will handle this as INT in SQL Server
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('guru', 'mapel_id');
    }
}
