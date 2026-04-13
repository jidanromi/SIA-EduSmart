<?php
$hostname   = 'IDEAPED-SLIM-3I';
$username   = 'dbsa';
$password   = 'P@ssw0rd';
$database   = 'EduSmartDB';
$dsn = "sqlsrv:Server=$hostname;Database=$database";

try {
    $pdo = new PDO($dsn, $username, $password);
    
    echo "Pemeriksaan User Tabrakan (Siswa vs Guru):\n";
    $sql = "SELECT u.id, u.username, u.role, g.nama as nama_guru, s.nama as nama_siswa 
            FROM users u
            LEFT JOIN guru g ON g.user_id = u.id
            LEFT JOIN siswa s ON s.user_id = u.id
            WHERE g.id IS NOT NULL AND s.id IS NOT NULL";
            
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "User ID: {$row['id']} | Username: {$row['username']} | Role: {$row['role']} | Guru: {$row['nama_guru']} | Siswa: {$row['nama_siswa']}\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
