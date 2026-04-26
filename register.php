<?php
session_start();
if(isset($_SESSION['role'])){
    if($_SESSION['role']=='admin') header("Location: admin_dashboard.php");
    elseif($_SESSION['role']=='organizer') header("Location: organizer_dashboard.php");
    else header("Location: participant_dashboard.php");
}
include "db.php";
$msg="";

if(isset($_POST['register'])){
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Password length validation
    if(strlen($password)<6){
        $msg="Password must be at least 6 characters.";
    } else {
        // Check for existing username/email/phone
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email' OR phone='$phone'");
        if(mysqli_num_rows($check) > 0){
            $msg="Username, email, or phone already exists.";
        } else {
            // Determine status based on role
            $status = ($role == 'organizer') ? 'pending' : 'active';

            // Insert into database
            $insert = mysqli_query($conn, "INSERT INTO users (first_name,last_name,username,email,phone,password,role,status) 
                                           VALUES ('$fname','$lname','$username','$email','$phone','$password','$role','$status')");

            if($insert){
                if($status=='pending'){
                    $msg="Registration successful. Your account is pending admin approval.";
                } else {
                    $msg="Registration successful. <a href='login.php'>Login here</a>.";
                }
            } else {
                $msg="Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Event Management System</h2>
    <nav>
        <a href="index.html">Home</a>
        <a href="login.php">Login</a>
    </nav>
</header>
<div class="container">
    <div class="card">
        <h2>Register</h2>
        <?php if($msg!="") echo "<p style='color:red;'>$msg</p>"; ?>
        <form method="post">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="organizer">Organizer</option>
                <option value="participant">Participant</option>
            </select>
            <button type="submit" name="register">Register</button>
        </form>
    </div>
</div>
</body>
</html>
