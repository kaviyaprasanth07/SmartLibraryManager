<?php
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to librarian login page
header("Location: librarian_login.php");
exit();
?>