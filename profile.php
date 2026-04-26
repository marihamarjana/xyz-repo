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

// Fetch current user info
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$uid'"));

// Update profile
if(isset($_POST['update_profile'])){
    $first_name = mysqli_real_escape_string($conn,$_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn,$_POST['last_name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    
    // Check email/phone uniqueness
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND id!='$uid'");
    $check_phone = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone' AND id!='$uid'");
    if(mysqli_num_rows($check_email)>0){
        $msg = "Email already exists!";
    } elseif(mysqli_num_rows($check_phone)>0){
        $msg = "Phone number already exists!";
    } else {
        mysqli_query($conn,"UPDATE users SET first_name='$first_name', last_name='$last_name', email='$email', phone='$phone' WHERE id='$uid'");
        $msg = "Profile updated successfully!";
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$uid'")); // refresh data
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>My Profile</h2>
    <?php 
        if($role=='admin') echo '<a href="admin_dashboard.php" class="btn">Back to Dashboard</a>';
        elseif($role=='organizer') echo '<a href="organizer_dashboard.php" class="btn">Back to Dashboard</a>';
        else echo '<a href="participant_dashboard.php">Back to Dashboard</a>';
    ?>
</header>
<div class="container">
    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>
    <div class="card">
        <form method="post">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?php echo $user['first_name']; ?>" required>
            
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?php echo $user['last_name']; ?>" required>
            
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>
            
            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</div>
</body>
</html>
