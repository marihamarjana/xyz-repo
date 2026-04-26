<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'participant'){
    header("Location: login.php");
    exit();
}
include "db.php";
$uid = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Participant Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Participant Dashboard</h2>
        <nav>
             <a href="available_events.php">Available Events</a>
             <a href="my_bookings.php">My Bookings</a>
             <a href="feedback.php">Give Feedback</a>
             <a href="profile.php">Profile</a>
             <a href="change_password.php">Change Password</a>
             <a href="logout.php">Logout</a>
        </nav>
    </header>
</div>
 <div class="container">
        <div class="card">
            <h3>Welcome, <?= $_SESSION['first_name']; ?></h3> 
        </div>
    </div>
</body>
</html>
