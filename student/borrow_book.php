<?php
include "../config/db.php";
include "../config/mail.php";

session_start();

/* ---------------------------
   VALIDATION
----------------------------*/
if(!isset($_GET['id']))
{
    echo "❌ Invalid Request (No Book ID)";
    exit;
}

$book_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/* ---------------------------
   GET BOOK DETAILS
----------------------------*/
$book_q = mysqli_query($conn,
"SELECT * FROM books WHERE id='$book_id'");

if(mysqli_num_rows($book_q) == 0)
{
    echo "❌ Book not found";
    exit;
}

$book = mysqli_fetch_assoc($book_q);

$title = $book['title'];

/* ---------------------------
   CHECK STOCK
----------------------------*/
if($book['available_copies'] <= 0)
{
    echo "❌ Book not available";
    exit;
}

/* ---------------------------
   BORROW DATE & DUE DATE
----------------------------*/
$borrow_date = date("Y-m-d");
$due_date = date("Y-m-d", strtotime("+14 days"));

/* ---------------------------
   INSERT RECORD
----------------------------*/
mysqli_query($conn,
"INSERT INTO borrow_records
(user_id, book_id, borrow_date, due_date, status)
VALUES
('$user_id','$book_id','$borrow_date','$due_date','issued')");

/* ---------------------------
   UPDATE STOCK
----------------------------*/
mysqli_query($conn,
"UPDATE books
SET available_copies = available_copies - 1
WHERE id='$book_id'");

/* ---------------------------
   ADD NOTIFICATION
----------------------------*/
mysqli_query($conn,
"INSERT INTO notifications(user_id,message)
VALUES(
'$user_id',
'📚 Borrowed: $title (Due: $due_date)'
)");

/* ---------------------------
   GET USER EMAIL
----------------------------*/
$user = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT email,name
FROM users
WHERE id='$user_id'")
);

$email = $user['email'];
$name = $user['name'];

/* ---------------------------
   SEND EMAIL
----------------------------*/
sendMail(
$email,
"📚 Book Borrowed Successfully",
"
<h2>Hello $name</h2>

<p>You have successfully borrowed:</p>

<h3>$title</h3>

<p><b>Borrow Date:</b> $borrow_date</p>

<p><b>Due Date:</b> $due_date</p>

<p>Please return the book before the due date.</p>
"
);

/* ---------------------------
   REDIRECT
----------------------------*/
header("Location: my_books.php");
exit;
?>
