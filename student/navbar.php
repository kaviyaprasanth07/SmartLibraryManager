<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../config/db.php";

/* GET UNREAD NOTIFICATIONS COUNT */
$user_id = $_SESSION['user_id'] ?? 0;
$unread_count = 0;

if($user_id) {
    $res = mysqli_query($conn,
    "SELECT COUNT(*) as c 
     FROM notifications 
     WHERE user_id='$user_id' AND is_read=0");

    if($res) {
        $row = mysqli_fetch_assoc($res);
        $unread_count = $row['c'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { margin:0; font-family:Arial; }

        .navbar{
            background:#2c3e50;
            padding:12px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            color:white;
            font-weight:bold;
        }

        .nav a{
            color:white;
            text-decoration:none;
            margin:0 10px;
            position:relative;
        }

        .nav a:hover{
            text-decoration:underline;
        }

        /* BADGE STYLE */
        .badge{
            position:absolute;
            top:-6px;
            right:-10px;
            background:red;
            color:white;
            font-size:12px;
            padding:2px 6px;
            border-radius:50%;
            font-weight:bold;
        }

        .user{
            color:white;
        }

        .logout{
            color:red;
            margin-left:10px;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="navbar">

    <div class="logo">📚 Library System</div>

    <div class="nav">

        <a href="dashboard.php">Home</a>

        <a href="search_books.php">Books</a>

        <a href="my_books.php">My Books</a>
        <!-- 🔔 NOTIFICATION WITH BELL -->
        <a href="notifications.php">
            🔔 Notifications

            <?php if($unread_count > 0) { ?>
                <span class="badge">
                    <?php echo $unread_count; ?>
                </span>
            <?php } ?>
        </a>

    </div>

    <div class="user">
        👤 <?php echo $_SESSION['username'] ?? 'User'; ?>
        <a class="logout" href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>