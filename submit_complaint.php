<?php
session_start();
if(!isset($_SESSION['username'])) exit;

$complaint = $_POST['complaint'];
$line = $_SESSION['username'] . "|" . $complaint . "|Pending\n";
file_put_contents("complaints.txt", $line, FILE_APPEND);

header("Location: dashboard.php?success=1");
?>
