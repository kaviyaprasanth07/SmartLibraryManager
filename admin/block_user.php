<?php
session_start();
include "../config/db.php";

/* ADMIN CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("Access Denied");
}

$id = $_GET['id'];

/* BLOCK USER */
mysqli_query($conn,
"UPDATE users SET status='blocked' WHERE id='$id'");

header("Location: manage_users.php");
exit();
?>