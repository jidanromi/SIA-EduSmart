<?php
$serverName = "IDEAPED-SLIM-3I";
$connectionOptions = [
    "Database" => "EduSmartDB",
    "Uid" => "dbsa",
    "PWD" => "P@ssw0rd"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) die(print_r(sqlsrv_errors(), true));

$sql = "INSERT INTO pengumuman (judul, isi, created_at, updated_at) VALUES 
        ('Persiapan Ujian Tengah Semester (UTS)', 'Diharapkan seluruh guru segera menginput soal UTS ke sistem.', GETDATE(), GETDATE()),
        ('Libur Hari Raya Idul Fitri', 'Pengumuman libur sekolah akan dimulai dari tanggal 15 April.', GETDATE(), GETDATE())";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) die(print_r(sqlsrv_errors(), true));

echo "Seed data inserted successfully.\n";
sqlsrv_close($conn);
