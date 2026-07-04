<?php
session_start();
include "navbar.php";
include "../config/db.php";

/* 🔐 ADMIN SAFETY CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("❌ Please login first (Admin Only)");
}

/* TODAY DATE */
$today = date("Y-m-d");

/* GET OVERDUE BOOKS */
$query = mysqli_query($conn,
"SELECT * FROM borrowed_books
 WHERE return_date < '$today'
 AND status = 'issued'
 ORDER BY return_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Overdue Books</title>

<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    margin:0;
}

.container{
    padding:20px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
}

th, td{
    padding:12px;
    border:1px solid #334155;
    text-align:center;
}

th{
    background:#334155;
}

.badge{
    padding:5px 10px;
    background:red;
    color:white;
    border-radius:5px;
}

.btn{
    padding:5px 10px;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="container">

<h2>📚 Overdue Books</h2>

<table>

<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Book Name</th>
    <th>Issue Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
if($query && mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_id']}</td>
                <td>{$row['book_name']}</td>
                <td>{$row['issue_date']}</td>
                <td>{$row['return_date']}</td>
                <td><span class='badge'>OVERDUE</span></td>
                <td>
                    <a class='btn' href='return_book.php?id={$row['id']}'>Return</a>
                </td>
              </tr>";
    }
}
else
{
    echo "<tr>
            <td colspan='7'>✅ No overdue books</td>
          </tr>";
}
?>

</table>

</div>

</body>
</html>