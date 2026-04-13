<?php
require 'app/Config/Paths.php';
require 'system/Test/bootstrap.php';

$db = \Config\Database::connect();
$guru = $db->table('guru')->where('id', 1)->get()->getRowArray();
$user = null;
if ($guru) {
    $user = $db->table('users')->where('id', $guru['user_id'])->get()->getRowArray();
}

echo "GURU DATA:\n";
print_r($guru);
echo "\nUSER DATA:\n";
print_r($user);
