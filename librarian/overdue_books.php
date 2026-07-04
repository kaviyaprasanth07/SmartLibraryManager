<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

$today = date("Y-m-d");

$result = mysqli_query($conn,
"SELECT br.*,
        u.name,
        b.title
 FROM borrow_records br
 JOIN users u ON br.user_id=u.id
 JOIN books b ON br.book_id=b.id
 WHERE br.status='issued'
 AND br.due_date < '$today'
 ORDER BY br.due_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Overdue Books</title>

<style>

body{
    margin:0;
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
    background:#dc2626;
    color:white;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

.late{
    color:red;
    font-weight:bold;
}

.fine{
    color:green;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="container">

<h2>⏰ Overdue Books</h2>

<table>

<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Book</th>
    <th>Due Date</th>
    <th>Days Late</th>
    <th>Current Fine</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
    $days_late =
    floor(
    (strtotime($today)-strtotime($row['due_date']))
    /86400
    );

    $fine = $days_late * 2;
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['due_date']; ?></td>

<td class="late">
<?php echo $days_late; ?> Days
</td>

<td class="fine">
₹<?php echo $fine; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>