<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
include "db.php";

// Determine which role to show
$roleToShow = isset($_GET['role']) ? $_GET['role'] : 'participant'; // default participants

// Handle Approve/Reject/Block/Unblock actions
if(isset($_GET['approve'])){
    mysqli_query($conn,"UPDATE users SET status='active' WHERE id='".$_GET['approve']."'");
    header("Location: manage_users.php?role=$roleToShow");
    exit();
}
if(isset($_GET['reject'])){
    // Delete rejected user
    mysqli_query($conn,"DELETE FROM users WHERE id='".$_GET['reject']."'");
    header("Location: manage_users.php?role=$roleToShow");
    exit();
}
if(isset($_GET['block'])){
    //Block user
    mysqli_query($conn,"UPDATE users SET status='blocked' WHERE id='".$_GET['block']."'");
    header("Location: manage_users.php?role=$roleToShow");
    exit();
}
if(isset($_GET['unblock'])){
    //Unblock user
    mysqli_query($conn,"UPDATE users SET status='active' WHERE id='".$_GET['unblock']."'");
    header("Location: manage_users.php?role=$roleToShow");
    exit();
}

// Fetch users of the selected role
$users = mysqli_query($conn,"SELECT * FROM users WHERE role='$roleToShow'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        tr:nth-child(even) {background-color: #f9f9f9;}
        tr:hover {background-color: #f1f1f1;}
        .action-btn { margin: 2px; }
    </style>
</head>
<body>
<header>
    <h2>Manage Users</h2>
    <nav>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </nav>
</header>
<div class="container">
    <div class="card">
        <h3>View Users</h3>
        <a href="manage_users.php?role=organizer" class="btn">View Organizers</a>
        <a href="manage_users.php?role=participant" class="btn">View Participants</a>
    </div>

    <div class="card">
        <h3><?= ucfirst($roleToShow); ?> List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u=mysqli_fetch_assoc($users)){ ?>
                <tr>
                    <td><?= $u['id']; ?></td>
                    <td><?= $u['first_name'].' '.$u['last_name']; ?></td>
                    <td><?= $u['username']; ?></td>
                    <td><?= $u['email']; ?></td>
                    <td><?= $u['phone']; ?></td>
                    <td><?= ucfirst($u['status']); ?></td>
                    <td>
                        <?php 
                        if($roleToShow=='organizer' && $u['status']=='pending'){ ?>
                            <a href="manage_users.php?approve=<?= $u['id']; ?>&role=<?= $roleToShow ?>" class="btn action-btn">Approve</a>
                            <a href="manage_users.php?reject=<?= $u['id']; ?>&role=<?= $roleToShow ?>" class="btn action-btn">Reject</a>
                        <?php } elseif($u['status']=='active'){ ?>
                            <a href="manage_users.php?block=<?= $u['id']; ?>&role=<?= $roleToShow ?>" class="btn action-btn">Block</a>
                        <?php } elseif($u['status']=='blocked'){ ?>
                            <a href="manage_users.php?unblock=<?= $u['id']; ?>&role=<?= $roleToShow ?>" class="btn action-btn">Unblock</a>
                        <?php }  ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
