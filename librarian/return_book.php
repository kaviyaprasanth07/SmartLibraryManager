<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

/* RETURN BOOK */
if(isset($_GET['return_id']))
{
    $borrow_id = intval($_GET['return_id']);

    $query = mysqli_query($conn,
    "SELECT br.*, b.title
     FROM borrow_records br
     JOIN books b ON br.book_id=b.id
     WHERE br.id='$borrow_id'
     AND br.status='issued'");

    if(mysqli_num_rows($query)>0)
    {
        $row = mysqli_fetch_assoc($query);

        $today = date("Y-m-d");

        $due_date = $row['due_date'];

        $fine = 0;
        $fine_per_day = 2;

        $days_late = floor(
        (strtotime($today)-strtotime($due_date))/86400
        );

        if($days_late > 0)
        {
            $fine = $days_late * $fine_per_day;
        }

        /* UPDATE RECORD */

        mysqli_query($conn,
        "UPDATE borrow_records
         SET status='returned',
             return_date='$today',
             fine='$fine'
         WHERE id='$borrow_id'");

        /* INCREASE STOCK */

        mysqli_query($conn,
        "UPDATE books
         SET available_copies=available_copies+1
         WHERE id='{$row['book_id']}'");

        /* SEND NOTIFICATION */

        $message =
        "📚 Book Returned: ".$row['title'].
        " | Fine Amount: ₹".$fine;

        mysqli_query($conn,
        "INSERT INTO notifications
        (user_id,message,is_read,created_at)
        VALUES
        ('{$row['user_id']}','$message',0,NOW())");
    }

    header("Location: return_book.php");
    exit();
}

/* GET ISSUED BOOKS */

$result = mysqli_query($conn,
"SELECT br.*,
        u.name,
        b.title
 FROM borrow_records br
 JOIN users u ON br.user_id=u.id
 JOIN books b ON br.book_id=b.id
 WHERE br.status='issued'
 ORDER BY br.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Return Books</title>

<style>

body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
}

.container{
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    color:black;
}

th{
    background:#1e293b;
    color:white;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

.return-btn{
    background:#22c55e;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>📚 Return Books</h2>

<table>

<tr>
<th>ID</th>
<th>Student</th>
<th>Book</th>
<th>Borrow Date</th>
<th>Due Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td><?php echo $row['due_date']; ?></td>

<td>

<a
class="return-btn"
href="return_book.php?return_id=<?php echo $row['id']; ?>"
onclick="return confirm('Return this book?')">

Return Book

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>