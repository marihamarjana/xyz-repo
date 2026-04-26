<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
include "db.php";

$total_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt FROM events"))['cnt'];
$pending_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt FROM events WHERE status='pending'"))['cnt'];
$accepted_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt FROM events WHERE status='accepted'"))['cnt'];
$declined_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt FROM events WHERE status='declined'"))['cnt'];
$total_participants = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt FROM users WHERE role='participant'"))['cnt'];

$event_participants = mysqli_query($conn,"SELECT e.title, COUNT(b.id) AS participant_count 
                                         FROM events e 
                                         LEFT JOIN bookings b ON e.id=b.event_id 
                                         GROUP BY e.id ORDER BY e.date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Reports</h2>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</header>
<div class="container">
    <div class="card">
        <h3>Overall Statistics</h3>
        <p>Total Events: <?php echo $total_events; ?></p>
        <p>Pending Events: <?php echo $pending_events; ?></p>
        <p>Accepted Events: <?php echo $accepted_events; ?></p>
        <p>Declined Events: <?php echo $declined_events; ?></p>
        <p>Total Participants: <?php echo $total_participants; ?></p>
    </div>

    <div class="card">
        <h3>Event-wise Participant Count</h3>
        <?php
        if(mysqli_num_rows($event_participants) > 0){
            echo "<table border='1' cellpadding='10' cellspacing='0' style='width:100%;'>";
            echo "<tr><th>Event Title</th><th>Participants</th></tr>";
            while($row = mysqli_fetch_assoc($event_participants)){
                echo "<tr><td>".$row['title']."</td><td>".$row['participant_count']."</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No events available.</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
