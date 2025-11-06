<?php
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$line = $username . "|" . $password . "|" . $role . "\n";
file_put_contents("users.txt", $line, FILE_APPEND);

header("Location: index.html");
?>
