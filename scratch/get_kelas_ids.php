<?php
$hostname   = 'IDEAPED-SLIM-3I';
$username   = 'dbsa';
$password   = 'P@ssw0rd';
$database   = 'EduSmartDB';
$dsn = "sqlsrv:Server=$hostname;Database=$database";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT id, nama_kelas FROM kelas");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . " | Kelas: " . $row['nama_kelas'] . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
