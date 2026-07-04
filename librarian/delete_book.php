<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn,
"DELETE FROM books WHERE id='$id'");

header("Location: manage_books.php");
exit();
?>