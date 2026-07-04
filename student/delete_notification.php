<?php
include "../config/db.php";

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM notifications WHERE id='$id'");

header("Location: notifications.php");
exit;
?>