<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id']))
{
    die("Invalid request");
}

$borrow_id = intval($_GET['id']);
$today = date("Y-m-d");

/* GET BORROW RECORD */
$query = mysqli_query($conn,
"SELECT * FROM borrow_records
 WHERE id='$borrow_id'
 AND user_id='$user_id'
 AND status='issued'");

if(mysqli_num_rows($query) == 0)
{
    die("No active record found");
}

$row = mysqli_fetch_assoc($query);

$book_id = $row['book_id'];
$due_date = $row['due_date'];

/* GET BOOK NAME */
$book_query = mysqli_query($conn,
"SELECT title FROM books WHERE id='$book_id'");

$book = mysqli_fetch_assoc($book_query);
$book_title = $book['title'];

/* CALCULATE FINE */
$fine_per_day = 2;
$fine = 0;

$days_late = floor(
    (strtotime($today) - strtotime($due_date))
    / 86400
);

if($days_late > 0)
{
    $fine = $days_late * $fine_per_day;
}

/* UPDATE BORROW RECORD */
mysqli_query($conn,
"UPDATE borrow_records
 SET status='returned',
     return_date='$today',
     fine='$fine'
 WHERE id='$borrow_id'");

/* UPDATE BOOK STOCK */
mysqli_query($conn,
"UPDATE books
 SET available_copies = available_copies + 1
 WHERE id='$book_id'");

/* CREATE NOTIFICATION */
$message = "📚 Book Returned Successfully

Book: $book_title

Due Date: $due_date
Returned Date: $today

Fine: ₹$fine";

/* SAVE NOTIFICATION */
mysqli_query($conn,
"INSERT INTO notifications
(user_id, message, is_read, created_at)
VALUES
('$user_id', '$message', 0, NOW())");

/* REDIRECT */
header("Location: my_books.php?msg=returned");
exit();
?>