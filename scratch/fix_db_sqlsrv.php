<?php
// Autoload
require_once __DIR__ . '/../app/Config/Constants.php';
require_once __DIR__ . '/../system/bootstrap.php';

$db = \Config\Database::connect();

echo "Memperbaiki tabel jadwal...\n";

try {
    // SQL Server syntax: ALTER TABLE table_name ALTER COLUMN column_name new_data_type [NULL | NOT NULL]
    $db->query("ALTER TABLE jadwal ALTER COLUMN kelas_id INT NULL");
    echo "Done: kelas_id is now nullable.\n";
    
    $db->query("ALTER TABLE jadwal ALTER COLUMN guru_id INT NULL");
    echo "Done: guru_id is now nullable.\n";
    
    echo "Semua perbaikan berhasil.\n";
} catch (\Exception $e) {
    echo "Gagal: " . $e->getMessage() . "\n";
}
