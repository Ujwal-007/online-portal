<?php
if(isset($_POST['index']) && isset($_POST['status'])){
    $index = $_POST['index'];
    $status = $_POST['status'];
    
    $complaints = file("complaints.txt", FILE_IGNORE_NEW_LINES);
    list($user, $text, $oldStatus) = explode("|", $complaints[$index]);
    $complaints[$index] = $user . "|" . $text . "|" . $status;
    file_put_contents("complaints.txt", implode("\n",$complaints)."\n");
    
    header("Location: dashboard.php?updated=$index");
}
?>
