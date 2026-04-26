<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'organizer'){
    header("Location: login.php");
    exit();
}
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Organizer Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Organizer Dashboard</h2>
        <nav>
            <a href="create_event.php">Create Event</a>
            <a href="my_events.php">My Events</a>
            <a href="participants.php">Participants</a>
            <a href="feedback.php">Feedbacks</a>
            <a href="change_password.php">Change Password</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h3>Welcome, <?= $_SESSION['first_name']; ?></h3> 
        </div>
    </div>
</body>
</html>
