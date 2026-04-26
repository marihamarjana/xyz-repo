<?php
session_start();
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','organizer'])){
    header("Location: login.php");
    exit();
}
include "db.php";

$uid = $_SESSION['user_id'];
$msg = "";

// Handle event creation
if(isset($_POST['create_event'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $date = $_POST['date'];
    $price = $_POST['price'];
    
    // Admin events auto-approved, organizer events pending
    $status = ($_SESSION['role']=='admin') ? 'accepted' : 'pending';

    mysqli_query($conn, "INSERT INTO events (organizer_id, title, description, venue, date, price, status) 
                         VALUES ('$uid','$title','$description','$venue','$date','$price','$status')");

    // Success message based on role
    $msg = ($status=='approved') ? "Event created successfully!" : "Event created successfully! Pending admin approval.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Create Event</h2>
        <a href="<?= ($_SESSION['role']=='admin') ? 'admin_dashboard.php' : 'organizer_dashboard.php' ?>">Back to Dashboard</a>
    </header>
    <div class="container">
        <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>
        <div class="card">
            <form method="post">
                <label>Event Title</label>
                <input type="text" name="title" required>

                <label>Description</label>
                <textarea name="description" required></textarea>

                <label>Venue</label>
                <input type="text" name="venue" required>

                <label>Date</label>
                <input type="date" name="date" required>

                <label>Price (0 for Free)</label>
                <input type="number" name="price" min="0" value="0" required>

                <button type="submit" name="create_event">Create Event</button>
            </form>
        </div>
    </div>
</body>
</html>
