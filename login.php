<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$users = file("users.txt", FILE_IGNORE_NEW_LINES);
$loggedIn = false;

foreach($users as $user){
    list($u, $p, $r) = explode("|", $user);
    if($u == $username && password_verify($password, $p) && $r == $role){
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $loggedIn = true;
        header("Location: dashboard.php");
        break;
    }
}

if(!$loggedIn){
    echo "Invalid credentials. <a href='index.html'>Go back</a>";
}
?>
