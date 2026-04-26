<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'participant'){
    header("Location: login.php");
    exit();
}
include "db.php";

$uid = $_SESSION['user_id'];

// Fetch bookings for this participant
$bookings = mysqli_query($conn, "
    SELECT b.id AS booking_id, e.title, e.date, e.venue, e.price, b.status, b.transaction_id
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    WHERE b.participant_id = '$uid'
    ORDER BY e.date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>My Bookings</h2>
    <a href="participant_dashboard.php">Back to Dashboard</a>
</header>
<div class="container">
    <?php
    if(mysqli_num_rows($bookings) > 0){
        while($b = mysqli_fetch_assoc($bookings)){
            echo "<div class='card'>";
            echo "<h3>".$b['title']."</h3>";
            echo "<p><strong>Date:</strong> ".$b['date']." | <strong>Venue:</strong> ".$b['venue']."</p>";
            echo "<p><strong>Price:</strong> ".($b['price']>0?$b['price']." BDT":"Free")."</p>";
            echo "<p><strong>Status:</strong> ".$b['status']."</p>";
            if($b['price']>0) echo "<p><strong>Transaction ID:</strong> ".$b['transaction_id']."</p>";
            echo "</div>";
        }
    } else {
        echo "<p>You have not booked any events yet.</p>";
    }
    ?>
</div>
</body>
</html>
