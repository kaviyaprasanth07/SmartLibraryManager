<?php
session_start();
include "../config/db.php";

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE users SET status='active' WHERE id='$id'");

header("Location: manage_users.php");
exit();
?>