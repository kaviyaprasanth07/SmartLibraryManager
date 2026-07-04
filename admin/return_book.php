<?php
session_start();
include "../config/db.php";

/* ADMIN CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("Access Denied");
}

$id = $_GET['id'];

/* UPDATE BOOK STATUS */
mysqli_query($conn,
"UPDATE borrowed_books 
 SET status='returned' 
 WHERE id='$id'");

echo "<script>
alert('Book marked as returned');
window.location='admin_overdue.php';
</script>";
?>