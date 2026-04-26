<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
include "db.php";

// Accept / Decline / Delete events
if(isset($_GET['accept'])){
    mysqli_query($conn,"UPDATE events SET status='accepted' WHERE id='".$_GET['accept']."'");
}
if(isset($_GET['decline'])){
    mysqli_query($conn,"UPDATE events SET status='declined' WHERE id='".$_GET['decline']."'");
}
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM events WHERE id='".$_GET['delete']."'");
}

// Fetch all events
$events = mysqli_query($conn,"SELECT e.*, u.first_name,u.last_name FROM events e JOIN users u ON e.organizer_id=u.id ORDER BY e.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Manage Events</h2>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</header>
<div class="container">
    <?php
    if(mysqli_num_rows($events) > 0){
        while($e = mysqli_fetch_assoc($events)){
            echo "<div class='card'>";
            echo "<h3>".$e['title']."</h3>";
            echo "<p><strong>Organizer:</strong> ".$e['first_name']." ".$e['last_name']."</p>";
            echo "<p><strong>Venue:</strong> ".$e['venue']." | <strong>Date:</strong> ".$e['date']."</p>";
            echo "<p><strong>Price:</strong> ".($e['price']>0?$e['price']." BDT":"Free")."</p>";
            echo "<p><strong>Status:</strong> ".$e['status']."</p>";

            // Admin actions
            if($e['status']=='pending'){
                echo "<a href='manage_events.php?accept=".$e['id']."' class='btn'>Accept</a> ";
                echo "<a href='manage_events.php?decline=".$e['id']."' class='btn'>Decline</a> ";
            }
            echo "<a href='manage_events.php?delete=".$e['id']."' class='btn' onclick='return confirm(\"Are you sure?\");'>Delete</a>";
            echo "</div>";
        }
    } else {
        echo "<p>No events available.</p>";
    }
    ?>
</div>
</body>
</html>
