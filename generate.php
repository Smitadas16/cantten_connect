<?php
$password = "soma@098";

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
?>