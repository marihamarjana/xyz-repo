<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include "db.php";

$msg="";
if(isset($_POST['change'])){
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $id = $_SESSION['user_id'];

    $check = mysqli_query($conn,"SELECT * FROM users WHERE id='$id' AND password='$old'");
    if(mysqli_num_rows($check)==1){
        if(strlen($new) < 6){
            $msg = "Password must be at least 6 characters.";
        } else {
            mysqli_query($conn,"UPDATE users SET password='$new' WHERE id='$id'");
            $msg = "Password updated successfully.";
        }
    } else {
        $msg = "Old password incorrect.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Change Password</h2>
    <nav>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </nav>
</header>
<div class="container">
    <div class="card">
        <h2>Change Password</h2>
        <?php if($msg!="") echo "<p style='color:red;'>$msg</p>"; ?>
        <form method="post">
            <input type="password" name="old_password" placeholder="Old Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <button type="submit" name="change">Update Password</button>
        </form>
    </div>
</div>
</body>
</html>
