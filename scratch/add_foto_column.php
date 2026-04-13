<?php
$serverName = "IDEAPED-SLIM-3I";
$connectionOptions = [
    "Database" => "EduSmartDB",
    "Uid" => "dbsa",
    "PWD" => "P@ssw0rd"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) die(print_r(sqlsrv_errors(), true));

$sql = "IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID('users') AND name = 'foto')
        ALTER TABLE users ADD foto VARCHAR(255) NULL";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt === false) die(print_r(sqlsrv_errors(), true));

echo "Column 'foto' added successfully to 'users' table.\n";
sqlsrv_close($conn);
