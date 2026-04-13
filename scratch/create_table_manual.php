<?php
$serverName = "IDEAPED-SLIM-3I";
$connectionOptions = [
    "Database" => "EduSmartDB",
    "Uid" => "dbsa",
    "PWD" => "P@ssw0rd"
];

// Establishes the connection
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

$sql = "IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'pengumuman')
        CREATE TABLE pengumuman (
            id INT IDENTITY(1,1) PRIMARY KEY,
            judul VARCHAR(255),
            isi TEXT,
            created_at DATETIME,
            updated_at DATETIME
        )";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

echo "Table 'pengumuman' created successfully.\n";

sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);
