<?php
require_once __DIR__ . '/app/Config/Constants.php';
require_once __DIR__ . '/system/bootstrap.php';

$db = \Config\Database::connect();
$fields = $db->getFieldData('jadwal');

foreach ($fields as $field) {
    echo "Field: " . $field->name . " | Nullable: " . ($field->nullable ? 'Yes' : 'No') . " | Type: " . $field->type . "\n";
}
