<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'participant'){
    header("Location: login.php");
    exit();
}
include "db.php";
$uid=$_SESSION['user_id'];
$msg="";

if(isset($_POST['book_event'])){
    $event_id=$_POST['event_id'];
    $txid=isset($_POST['transaction_id']) ? $_POST['transaction_id'] : '';
    mysqli_query($conn,"INSERT INTO bookings (event_id,participant_id,transaction_id,status) VALUES ('$event_id','$uid','$txid','pending')");
    $msg="Booking submitted!";
}

$events = mysqli_query($conn,"SELECT * FROM events WHERE status='accepted'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h2>Available Events</h2><a href="participant_dashboard.php">Back to Dashboard</a></header>
<div class="container">
    <?php
    while($e=mysqli_fetch_assoc($events)){
        echo "<div class='card'>";
        echo "<h3>".$e['title']."</h3><p>".$e['description']."</p>";
        echo "<p>Venue: ".$e['venue']." | Date: ".$e['date']." | Price: ".($e['price']>0?$e['price']." BDT":"Free")."</p>";

        $bk=mysqli_query($conn,"SELECT * FROM bookings WHERE participant_id='$uid' AND event_id='".$e['id']."'");
        if(mysqli_num_rows($bk)==0){
            echo "<form method='post'>";
            echo "<input type='hidden' name='event_id' value='".$e['id']."'>";
            if($e['price']>0) echo "<input type='text' name='transaction_id' placeholder='Transaction ID (bkash/nagad)' required>";
            echo "<button type='submit' name='book_event'>Book Event</button>";
            echo "</form>";
        } else {
            $b=mysqli_fetch_assoc($bk);
            echo "<p>Booking Status: ".$b['status']."</p>";
        }
        echo "</div>";
    }
    if($msg!="") echo "<p style='color:green;'>$msg</p>";
    ?>
</div>
</body>
</html>
