<?php
$hostname   = 'IDEAPED-SLIM-3I';
$username   = 'dbsa';
$password   = 'P@ssw0rd';
$database   = 'EduSmartDB';
$dsn = "sqlsrv:Server=$hostname;Database=$database";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Guru dengan Mapel ID 14 (MTK Peminatan):\n";
    $stmt = $pdo->query("SELECT id, nama, mapel_id FROM guru WHERE mapel_id = 14 OR nama LIKE '%Evi%' OR nama LIKE '%Dani%'");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . " | Nama: " . $row['nama'] . " | MapelID: " . $row['mapel_id'] . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
