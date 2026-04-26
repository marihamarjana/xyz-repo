<?php
session_start();
include "db.php";

// ----------------------
// SESSION & ROLE CHECK
// ----------------------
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

// ----------------------
// GET EVENT ID
// ----------------------
if(!isset($_GET['event_id'])){
    header("Location: my_events.php");
    exit();
}

$event_id = intval($_GET['event_id']);

// ----------------------
// FETCH EVENT DATA
// ----------------------
$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id' AND organizer_id='$uid'"));

if(!$event){
    echo "<h2>You cannot edit this event.</h2>";
    exit();
}

$msg = "";

// ----------------------
// HANDLE UPDATE
// ----------------------
if(isset($_POST['update_event'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $venue = mysqli_real_escape_string($conn,$_POST['venue']);
    $date = $_POST['date'];
    $price = $_POST['price'];

    $update_sql = "UPDATE events SET 
                    title='$title',
                    description='$description',
                    venue='$venue',
                    date='$date',
                    price='$price',
                    status='pending'
                    WHERE id='$event_id' AND organizer_id='$uid'";

    if(mysqli_query($conn, $update_sql)){
        $msg = "Event updated successfully! Status is now pending for admin approval.";
        // Refresh event data
        $event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id' AND organizer_id='$uid'"));
    } else {
        $msg = "Update failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Edit Event</h2>
    <a href="my_events.php" >Back to My Events</a>
</header>
<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>
    <div class="card">
        <form method="post">
            <label>Event Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>

            <label>Description</label>
            <textarea name="description" required><?php echo htmlspecialchars($event['description']); ?></textarea>

            <label>Venue</label>
            <input type="text" name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" required>

            <label>Date</label>
            <input type="date" name="date" value="<?php echo $event['date']; ?>" required>

            <label>Price (0 for Free)</label>
            <input type="number" name="price" min="0" value="<?php echo $event['price']; ?>" required>

            <button type="submit" name="update_event">Update Event</button>
        </form>
    </div>
</div>
</body>
</html>
