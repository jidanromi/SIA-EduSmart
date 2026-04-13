<?php
$hostname   = 'IDEAPED-SLIM-3I';
$username   = 'dbsa';
$password   = 'P@ssw0rd';
$database   = 'EduSmartDB';
$dsn = "sqlsrv:Server=$hostname;Database=$database";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Memperbaiki tabel jadwal...\n";
    $pdo->exec("ALTER TABLE jadwal ALTER COLUMN kelas_id INT NULL");
    $pdo->exec("ALTER TABLE jadwal ALTER COLUMN guru_id INT NULL");
    echo "Selesai!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
