<?php
session_start();
include "../config/db.php";

/* 🔐 ADMIN ACCESS CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("❌ Access Denied (Admin Only)");
}

/* GET BOOK ID */
if(!isset($_GET['id']))
{
    die("❌ Invalid Request");
}

$id = $_GET['id'];
$today = date("Y-m-d");

/* CHECK IF BOOK EXISTS */
$check = mysqli_query($conn,
"SELECT * FROM borrowed_books WHERE id='$id'");

if(mysqli_num_rows($check) == 0)
{
    die("❌ Book not found");
}

/* UPDATE BOOK STATUS TO RETURNED */
mysqli_query($conn,
"UPDATE borrowed_books 
 SET status='returned',
     actual_return_date='$today'
 WHERE id='$id'");

/* REDIRECT BACK */
header("Location: admin_overdue.php");
exit();
?>