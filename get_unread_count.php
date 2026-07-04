<?php
include "../config/db.php";
session_start();

$user_id = $_SESSION['user_id'];

$q = mysqli_query($conn,
"SELECT COUNT(*) as total 
 FROM notifications 
 WHERE user_id='$user_id' AND is_read=0");

$row = mysqli_fetch_assoc($q);

echo $row['total'];
?>