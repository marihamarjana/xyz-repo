<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'organizer'){
    header("Location: login.php");
    exit();
}
include "db.php";
$org_id = $_SESSION['user_id'];
$msg="";

if(isset($_POST['create_event'])){
    $title=$_POST['title']; $desc=$_POST['description']; $venue=$_POST['venue'];
    $date=$_POST['date']; $price=$_POST['price'];
    mysqli_query($conn,"INSERT INTO events (organizer_id,title,description,venue,date,price,status) VALUES ('$org_id','$title','$desc','$venue','$date','$price','pending')");
    $msg="Event Created!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h2>Create Event</h2><a href="organizer_dashboard.php">Back to Dashboard</a></header>
<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>
    <form method="post">
        <input type="text" name="title" placeholder="Event Title" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="text" name="venue" placeholder="Venue" required>
        <input type="date" name="date" required>
        <input type="number" step="0.01" name="price" placeholder="Price (0 for Free)" required>
        <button type="submit" name="create_event">Create Event</button>
    </form>
</div>
</body>
</html>
