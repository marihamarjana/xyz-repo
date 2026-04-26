<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Admin Dashboard</h2>
        <nav>
            <a href="create_event.php">Create Event</a>
            <a href="my_events.php">My Events</a>
            <a href="manage_events.php">Manage Events</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="reports.php">Reports</a>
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
