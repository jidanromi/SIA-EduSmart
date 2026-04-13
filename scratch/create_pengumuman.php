<?php
require 'app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootWeb($paths);

$db = \Config\Database::connect();
$forge = \Config\Database::forge();

$forge->addField([
    'id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
    'judul' => ['type' => 'VARCHAR', 'constraint' => 255],
    'isi'   => ['type' => 'TEXT'],
    'created_at' => ['type' => 'DATETIME', 'null' => true],
    'updated_at' => ['type' => 'DATETIME', 'null' => true],
]);
$forge->addKey('id', true);
$forge->createTable('pengumuman', true);

echo "Table 'pengumuman' created (or already exists).\n";
