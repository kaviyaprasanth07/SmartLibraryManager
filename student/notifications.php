<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET NOTIFICATIONS */
$result = mysqli_query($conn,
"SELECT * FROM notifications 
 WHERE user_id='$user_id'
 ORDER BY id DESC");

/* GROUPING */
$today = [];
$yesterday = [];
$older = [];

while($row = mysqli_fetch_assoc($result)) {

    $created = strtotime($row['created_at']);

    if(date("Y-m-d", $created) == date("Y-m-d")) {
        $today[] = $row;
    }
    elseif(date("Y-m-d", $created) == date("Y-m-d", strtotime("-1 day"))) {
        $yesterday[] = $row;
    }
    else {
        $older[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    margin-top:80px;
}

.card{
    background:white;
    padding:15px;
    margin:10px 0;
    border-radius:8px;
    box-shadow:0 0 5px rgba(0,0,0,0.1);
}

.unread{
    border-left:5px solid red;
}

.read{
    border-left:5px solid green;
}

.badge-unread{
    background:red;
    color:white;
    padding:3px 6px;
    border-radius:5px;
    font-size:12px;
}

.badge-read{
    background:green;
    color:white;
    padding:3px 6px;
    border-radius:5px;
    font-size:12px;
}

.actions a{
    margin-right:10px;
    text-decoration:none;
}

.empty{
    text-align:center;
    color:gray;
    margin:20px 0;
}

</style>
</head>

<body>

<div class="container">

<h2>🔔 Notifications</h2>

<!-- TODAY -->
<?php if(count($today) > 0) { ?>
<h3>📅 Today</h3>

<?php foreach($today as $n) { ?>

<div class="card <?php echo ($n['is_read']==0)?'unread':'read'; ?>">

    <p><?php echo $n['message']; ?></p>
    <small><?php echo $n['created_at']; ?></small>
    <br><br>

    <span class="<?php echo ($n['is_read']==0)?'badge-unread':'badge-read'; ?>">
        <?php echo ($n['is_read']==0) ? "Unread" : "Read"; ?>
    </span>

    <div class="actions">
        <?php if($n['is_read']==0) { ?>
            <a href="mark_read.php?id=<?php echo $n['id']; ?>">✔ Mark as Read</a>
        <?php } ?>

        <a href="delete_notification.php?id=<?php echo $n['id']; ?>"
           onclick="return confirm('Delete notification?')"
           style="color:red;">
           🗑 Delete
        </a>
    </div>

</div>

<?php } ?>
<?php } ?>

<!-- YESTERDAY -->
<?php if(count($yesterday) > 0) { ?>
<h3>📅 Yesterday</h3>

<?php foreach($yesterday as $n) { ?>

<div class="card <?php echo ($n['is_read']==0)?'unread':'read'; ?>">

    <p><?php echo $n['message']; ?></p>
    <small><?php echo $n['created_at']; ?></small>
    <br><br>

    <span class="<?php echo ($n['is_read']==0)?'badge-unread':'badge-read'; ?>">
        <?php echo ($n['is_read']==0) ? "Unread" : "Read"; ?>
    </span>

    <div class="actions">
        <?php if($n['is_read']==0) { ?>
            <a href="mark_read.php?id=<?php echo $n['id']; ?>">✔ Mark as Read</a>
        <?php } ?>

        <a href="delete_notification.php?id=<?php echo $n['id']; ?>"
           onclick="return confirm('Delete notification?')"
           style="color:red;">
           🗑 Delete
        </a>
    </div>

</div>

<?php } ?>
<?php } ?>

<!-- OLDER -->
<?php if(count($older) > 0) { ?>
<h3>📅 Older</h3>

<?php foreach($older as $n) { ?>

<div class="card <?php echo ($n['is_read']==0)?'unread':'read'; ?>">

    <p><?php echo $n['message']; ?></p>
    <small><?php echo $n['created_at']; ?></small>
    <br><br>

    <span class="<?php echo ($n['is_read']==0)?'badge-unread':'badge-read'; ?>">
        <?php echo ($n['is_read']==0) ? "Unread" : "Read"; ?>
    </span>

    <div class="actions">
        <?php if($n['is_read']==0) { ?>
            <a href="mark_read.php?id=<?php echo $n['id']; ?>">✔ Mark as Read</a>
        <?php } ?>

        <a href="delete_notification.php?id=<?php echo $n['id']; ?>"
           onclick="return confirm('Delete notification?')"
           style="color:red;">
           🗑 Delete
        </a>
    </div>
</div>

<?php } ?>
<?php } ?>

<!-- EMPTY STATE -->
<?php if(count($today)==0 && count($yesterday)==0 && count($older)==0) { ?>
    <div class="empty">No notifications found 📭</div>
<?php } ?>

</div>

</body>
</html>