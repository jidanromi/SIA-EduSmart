<?php
require 'app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/bootstrap.php';

$db = \Config\Database::connect();
try {
    $db->query("ALTER TABLE siswa ADD catatan TEXT NULL");
    echo "Success: Column 'catatan' added to 'siswa' table.";
} catch (\Exception $e) {
    echo "Info: " . $e->getMessage();
}
