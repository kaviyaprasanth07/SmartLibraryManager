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
"SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Books</title>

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

h2{
    margin-bottom:20px;
}

.add-btn{
    background:#22c55e;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:6px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    color:black;
}

th{
    background:#1e293b;
    color:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

.edit{
    background:#3b82f6;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:red;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

</style>
</head>

<body>

<div class="container">

<h2>📚 Manage Books</h2>

<a href="add_book.php" class="add-btn">
➕ Add New Book
</a>

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Total</th>
    <th>Available</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['total_copies']; ?></td>

<td><?php echo $row['available_copies']; ?></td>

<td>

<a href="edit_book.php?id=<?php echo $row['id']; ?>"
class="edit">
Edit
</a>

<a href="delete_book.php?id=<?php echo $row['id']; ?>"
class="delete"
onclick="return confirm('Delete this book?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>