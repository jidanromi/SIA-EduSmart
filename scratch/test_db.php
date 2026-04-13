<?php
$c = @new mysqli("localhost", "root", "");
if ($c->connect_error) {
    echo "fail: " . $c->connect_error;
} else {
    echo "success";
}
