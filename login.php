<?php
session_start();
if(isset($_SESSION['role'])){
    if($_SESSION['role']=='admin') header("Location: admin_dashboard.php");
    elseif($_SESSION['role']=='organizer') header("Location: organizer_dashboard.php");
    else header("Location: participant_dashboard.php");
}
include "db.php";
$msg="";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Case-insensitive username check
    $check = mysqli_query($conn, "SELECT * FROM users WHERE LOWER(username)=LOWER('$username') AND password='$password'");
    
    if(mysqli_num_rows($check) == 1){
        $user = mysqli_fetch_assoc($check);

        // Handle user status
        switch($user['status']){
            case 'active':
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['first_name'] = $user['first_name'];

                if($user['role'] == 'admin') header("Location: admin_dashboard.php");
                elseif($user['role'] == 'organizer') header("Location: organizer_dashboard.php");
                else header("Location: participant_dashboard.php");
                exit();
            case 'pending':
                $msg = "Your account is not approved yet. Please wait for admin approval.";
                break;
            case 'rejected':
                $msg = "Your registration was rejected. Contact admin for details.";
                break;
            case 'blocked':
                $msg = "Your account is blocke. Contact admin.";
                break;
        }

    } else {
        $msg = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Event Management System</h2>
    <nav>
        <a href="index.html">Home</a>
        <a href="register.php">Register</a>
    </nav>
</header>
<div class="container">
    <div class="card">
        <h2>Login</h2>
        <?php if($msg != "") echo "<p style='color:red;'>$msg</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</div>
</body>
</html>
