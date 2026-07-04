<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

$result = mysqli_query($conn,
"SELECT br.*,
        u.name,
        b.title
 FROM borrow_records br
 JOIN users u ON br.user_id = u.id
 JOIN books b ON br.book_id = b.id
 ORDER BY br.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Records</title>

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
    background:#1e293b;
    color:white;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

.returned{
    color:green;
    font-weight:bold;
}

.issued{
    color:orange;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="container">

<h2>📖 Borrow Records</h2>

<table>

<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Book</th>
    <th>Borrow Date</th>
    <th>Due Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Fine</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td><?php echo $row['due_date']; ?></td>

<td>
<?php
echo !empty($row['return_date'])
    ? $row['return_date']
    : "-";
?>
</td>

<td>
<?php if($row['status']=="returned"){ ?>
    <span class="returned">✔ Returned</span>
<?php } else { ?>
    <span class="issued">📖 Issued</span>
<?php } ?>
</td>

<td>₹<?php echo $row['fine']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>