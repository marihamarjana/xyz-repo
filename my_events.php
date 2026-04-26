<?php
session_start();

// Access control: Only admin & organizer
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 'organizer' && $_SESSION['role'] != 'admin') {
    echo "<h2>You are not allowed to access this page.</h2>";
    exit();
}

include "db.php";

$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];
$msg = "";


// DELETE EVENT (Admin or Organizer can delete only their events)
if (isset($_GET['delete'])) {
    $event_id = intval($_GET['delete']);

    // Delete event only if it belongs to logged in user
    mysqli_query($conn, "DELETE FROM events WHERE id='$event_id' AND organizer_id='$uid'");
    mysqli_query($conn, "DELETE FROM bookings WHERE event_id='$event_id'");

    $msg = "Event deleted successfully!";
}

// FETCH EVENTS created ONLY by this user (for admin & organizer both)
$events = mysqli_query($conn, "
    SELECT * FROM events 
    WHERE organizer_id='$uid' 
    ORDER BY date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>My Events</h2>

    <?php if($role == 'admin'){ ?>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    <?php } else { ?>
        <a href="organizer_dashboard.php">Back to Dashboard</a>
    <?php } ?>

</header>

<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>

    <?php
    if (mysqli_num_rows($events) > 0) {
        while ($e = mysqli_fetch_assoc($events)) {
            ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($e['title']); ?> | Status: <?php echo $e['status']; ?></h3>
                <p>
                    <strong>Date:</strong> <?php echo htmlspecialchars($e['date']); ?>
                    | <strong>Venue:</strong> <?php echo htmlspecialchars($e['venue']); ?>
                </p>
                <p><strong>Price:</strong> <?php echo htmlspecialchars($e['price']); ?></p>

                <!-- VIEW PARTICIPANTS -->
                <a href="participants.php?event_id=<?php echo $e['id']; ?>" class="btn">View Participants</a>

                <!-- EDIT EVENT -->
                <a href="edit_event.php?event_id=<?php echo $e['id']; ?>" class="btn">Edit</a>

                <!-- DELETE EVENT -->
                <a href="my_events.php?delete=<?php echo $e['id']; ?>" 
                   class="btn" 
                   onclick="return confirm('Are you sure you want to delete this event?')">
                    Delete
                </a>
            </div>
            <?php
        }
    } else {
        echo "<p>You have not created any events yet.</p>";
    }
    ?>
</div>

</body>
</html>
