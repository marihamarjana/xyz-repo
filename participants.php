<?php
session_start();
include "db.php";

// SESSION & ROLE CHECK
if(!isset($_SESSION['user_id']) || !isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Only admin and organizer allowed
if($role != 'organizer' && $role != 'admin'){
    echo "<h2>You are not allowed to access this page.</h2>";
    exit();
}

$msg = "";

// HANDLE ACCEPT/DECLINE
if(isset($_GET['accept'])){
    $booking_id = intval($_GET['accept']);
    
    // Only allow accept if booking belongs to event of this user
    $check = mysqli_query($conn, "SELECT b.id FROM bookings b JOIN events e ON b.event_id = e.id WHERE b.id='$booking_id' AND e.organizer_id='$uid'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE bookings SET status='accepted' WHERE id='$booking_id'");
        $msg = "Participant booking accepted successfully!";
    }
}

if(isset($_GET['decline'])){
    $booking_id = intval($_GET['decline']);
    
    // Only allow decline if booking belongs to event of this user
    $check = mysqli_query($conn, "SELECT b.id FROM bookings b JOIN events e ON b.event_id = e.id WHERE b.id='$booking_id' AND e.organizer_id='$uid'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE bookings SET status='declined' WHERE id='$booking_id'");
        $msg = "Participant booking declined.";
    }
}

// FETCH events of this user
$events = mysqli_query($conn, "SELECT * FROM events WHERE organizer_id='$uid' ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Participants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Participants for My Events</h2>
    <?php if($role == 'admin'){ ?>
        <a href="admin_dashboard.php" >Back to Dashboard</a>
    <?php } else { ?>
        <a href="organizer_dashboard.php" >Back to Dashboard</a>
    <?php } ?>
</header>
<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>
    <?php
    if(mysqli_num_rows($events) > 0){
        while($e = mysqli_fetch_assoc($events)){
            echo "<div class='card'>";
            echo "<h3>".htmlspecialchars($e['title'])." | Status: ".htmlspecialchars($e['status'])."</h3>";

            // Fetch participants for this event
            $participants = mysqli_query($conn, "SELECT b.*, u.first_name, u.last_name, u.email, u.phone 
                                                FROM bookings b 
                                                JOIN users u ON b.participant_id = u.id 
                                                WHERE b.event_id='".$e['id']."' ORDER BY b.id DESC");
            if(mysqli_num_rows($participants) > 0){
                echo "<table border='1' cellpadding='5' cellspacing='0' style='width:100%; margin-top:10px;'>";
                echo "<tr><th>Name</th><th>Email</th><th>Phone</th><th>Transaction ID</th><th>Status</th><th>Actions</th></tr>";
                while($p = mysqli_fetch_assoc($participants)){
                    echo "<tr>";
                    echo "<td>".htmlspecialchars($p['first_name'])." ".htmlspecialchars($p['last_name'])."</td>";
                    echo "<td>".htmlspecialchars($p['email'])."</td>";
                    echo "<td>".htmlspecialchars($p['phone'])."</td>";
                    echo "<td>".htmlspecialchars($p['transaction_id'])."</td>";
                    echo "<td>".htmlspecialchars($p['status'])."</td>";
                    if($p['status']=='pending'){
                        echo "<td><a href='participants.php?accept=".$p['id']."' class='btn'>Accept</a> ";
                        echo "<a href='participants.php?decline=".$p['id']."' class='btn'>Decline</a></td>";
                    } else {
                        echo "<td>—</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No participants for this event yet.</p>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>You have not created any events yet.</p>";
    }
    ?>
</div>
</body>
</html>
