<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.html");
    exit;
}

$complaints = file("complaints.txt", FILE_IGNORE_NEW_LINES);

// Stats for admin
$resolved = $pending = $in_progress = 0;
foreach($complaints as $line){
    list($user, $text, $status) = explode("|", $line);
    if($status == "Resolved") $resolved++;
    elseif($status == "Pending") $pending++;
    elseif($status == "In Progress") $in_progress++;
}

// Highlight updated complaint
$highlight_index = isset($_GET['updated']) ? intval($_GET['updated']) : -1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - OnlineSeva</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="animated-header">
        <img src="nepalflag.png" alt="Nepal Flag" class="flag-icon">
        Welcome, <?php echo $_SESSION['username']; ?>!
    </h1>
    <a href="logout.php" style="float:right; margin-top:-40px;">Logout</a>

    <!-- Floating confetti -->
    <div class="confetti-container">
        <?php for($i=0;$i<20;$i++): ?>
        <div class="confetti" style="left:<?php echo rand(0,90); ?>%; animation-duration: <?php echo rand(3,6); ?>s;"></div>
        <?php endfor; ?>
    </div>

    <?php if($_SESSION['role'] == 'citizen'): ?>
        <?php if(isset($_GET['success'])): ?>
            <div class="notification">Complaint submitted successfully!</div>
        <?php endif; ?>
        <h2>Your Complaints</h2>
        <form action="submit_complaint.php" method="POST">
            <textarea name="complaint" placeholder="Write your complaint..." required></textarea>
            <button type="submit">Submit Complaint</button>
        </form>
        <ul>
        <?php
        foreach($complaints as $index => $line){
            list($user, $text, $status) = explode("|", $line);
            if($user == $_SESSION['username']){
                $status_class = "status-".str_replace(' ', '\ ', $status);
                echo "<li class='$status_class animated-card'>
                        <img src='nepalflag.png' class='ministry-icon'>
                        $text - <strong>Status: $status</strong>
                      </li>";
            }
        }
        ?>
        </ul>
    <?php else: ?>
        <div class="stats">
            <div class="card animated-card">Total: <?php echo count($complaints); ?></div>
            <div class="card animated-card">Resolved: <?php echo $resolved; ?></div>
            <div class="card animated-card">In Progress: <?php echo $in_progress; ?></div>
            <div class="card animated-card">Pending: <?php echo $pending; ?></div>
        </div>
        <h2>All Complaints</h2>
        <ul>
        <?php
        foreach($complaints as $index => $line){
            list($user, $text, $status) = explode("|", $line);
            $status_class = "status-".str_replace(' ', '\ ', $status);
            $flash_class = ($highlight_index === $index) ? "status-flash" : "";
            echo "<li class='$status_class $flash_class animated-card'>
                    <img src='images/ministry-icon.png' class='ministry-icon'>
                    <span>$user: $text - <strong>Status: $status</strong></span>
                    <form action='update_status.php' method='POST' style='display:inline'>
                        <input type='hidden' name='index' value='$index'>
                        <select name='status'>
                            <option value='Pending' ".($status=='Pending'?'selected':'').">Pending</option>
                            <option value='In Progress' ".($status=='In Progress'?'selected':'').">In Progress</option>
                            <option value='Resolved' ".($status=='Resolved'?'selected':'').">Resolved</option>
                        </select>
                        <button type='submit'>Update</button>
                    </form>
                  </li>";
        }
        ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>
