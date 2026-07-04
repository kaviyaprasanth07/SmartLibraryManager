<?php
session_start();

/* REMOVE ALL SESSION DATA */
$_SESSION = [];

/* DESTROY SESSION */
session_destroy();

/* REDIRECT TO LOGIN */
header("Location: admin_login.php");
exit();
?>