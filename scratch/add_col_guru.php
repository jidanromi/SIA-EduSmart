<?php
$hostname   = 'IDEAPED-SLIM-3I';
$username   = 'dbsa';
$password   = 'P@ssw0rd';
$database   = 'EduSmartDB';
$dsn = "sqlsrv:Server=$hostname;Database=$database";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Menambahkan kolom mapel_id ke tabel guru...\n";
    $pdo->exec("ALTER TABLE guru ADD mapel_id INT NULL");
    echo "Selesai!\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "already") !== false) {
        echo "Kolom sudah ada.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
