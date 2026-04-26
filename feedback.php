<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];
$msg = "";

// Handle feedback submission (participant only)
if($role == 'participant' && isset($_POST['submit_feedback'])){
    $booking_id = $_POST['booking_id'];
    $rating = $_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Check if feedback already exists for this booking
    $exists = mysqli_query($conn, "SELECT * FROM feedback WHERE booking_id='$booking_id'");
    
    if(mysqli_num_rows($exists) > 0){
        $msg = "You have already submitted feedback for this booking.";
    } else {
        // Only allow feedback for accepted bookings
        $check = mysqli_query($conn, "SELECT * FROM bookings WHERE id='$booking_id' AND participant_id='$uid' AND status='accepted'");
        if(mysqli_num_rows($check) > 0){
            mysqli_query($conn, "INSERT INTO feedback (booking_id, rating, comment) VALUES ('$booking_id','$rating','$comment')");
            $msg = "Feedback submitted successfully!";
        } else {
            $msg = "Cannot submit feedback for this booking.";
        }
    }
}


// Fetch feedback based on role
if($role == 'participant'){
    $sql = "SELECT f.*, e.title 
            FROM feedback f 
            JOIN bookings b ON f.booking_id = b.id
            JOIN events e ON b.event_id = e.id
            WHERE b.participant_id = '$uid'";
} elseif($role == 'organizer'){
    $sql = "SELECT f.*, e.title, u.first_name, u.last_name
            FROM feedback f
            JOIN bookings b ON f.booking_id = b.id
            JOIN events e ON b.event_id = e.id
            JOIN users u ON b.participant_id = u.id
            WHERE e.organizer_id = '$uid'";
} else { // admin
    $sql = "SELECT f.*, e.title, u.first_name, u.last_name
            FROM feedback f
            JOIN bookings b ON f.booking_id = b.id
            JOIN events e ON b.event_id = e.id
            JOIN users u ON b.participant_id = u.id";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Feedback</h2>
    <a href="<?= ($role=='admin') ? 'admin_dashboard.php' : ($role=='organizer' ? 'organizer_dashboard.php' : 'participant_dashboard.php') ?>">Back to Dashboard</a>
</header>
<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>

    <?php if($role == 'participant'): ?>
    <div class="card">
        <h3>Submit Feedback</h3>
        <form method="post">
            <label>Select Booking</label>
            <select name="booking_id" required>
                <?php
                $bookings = mysqli_query($conn, "SELECT b.id, e.title 
                                                 FROM bookings b 
                                                 JOIN events e ON b.event_id = e.id 
                                                 WHERE b.participant_id='$uid' AND b.status='accepted'");
                while($b = mysqli_fetch_assoc($bookings)){
                    echo "<option value='".$b['id']."'>".$b['title']."</option>";
                }
                ?>
            </select>

            <label>Rating</label>
            <div class="star-rating">
                <?php for($i=5;$i>=1;$i--): ?>
                    <input type="radio" id="star<?=$i?>" name="rating" value="<?=$i?>" required>
                    <label for="star<?=$i?>">★</label>
                <?php endfor; ?>
            </div>

            <label>Comment</label>
            <textarea name="comment" required></textarea>

            <button type="submit" name="submit_feedback">Submit Feedback</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="card">
        <h3>Feedback List</h3>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($f = mysqli_fetch_assoc($result)){
                echo "<div class='card'>";
                echo "<h4>Event: ".$f['title']."</h4>";
                if($role != 'participant'){
                    echo "<p>Participant: ".$f['first_name']." ".$f['last_name']."</p>";
                }
                echo "<p>Rating: ".$f['rating']." / 5</p>";
                echo "<p>Comment: ".$f['comment']."</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No feedback available.</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
