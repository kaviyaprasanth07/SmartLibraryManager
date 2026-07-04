<?php
session_start();
include "navbar.php";
include "../config/db.php";

/* ADMIN CHECK */
if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

/* GET BORROW RECORDS */
$result = mysqli_query($conn,
"SELECT br.*, u.name, u.email, b.title
 FROM borrow_records br
 JOIN users u ON br.user_id = u.id
 JOIN books b ON br.book_id = b.id
 ORDER BY br.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Borrows</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0f172a;
    color:white;
}

.container{
    margin-top:30px;
}

table{
    background:white;
    color:black;
}

.status-issued{
    color:orange;
    font-weight:bold;
}

.status-returned{
    color:green;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="container">

<h2>📚 All Borrow Records</h2>

<table class="table table-bordered table-striped mt-3">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>User Name</th>
    <th>Email</th>
    <th>Book</th>
    <th>Borrow Date</th>
    <th>Due Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Fine</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0) { ?>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['title']; ?></td>

    <td><?php echo $row['borrow_date']; ?></td>

    <td><?php echo $row['due_date']; ?></td>

    <td><?php echo $row['return_date'] ?? '-'; ?></td>

    <td>
        <?php if($row['status'] == "issued") { ?>
            <span class="status-issued">Borrowed</span>
        <?php } else { ?>
            <span class="status-returned">Returned</span>
        <?php } ?>
    </td>

    <td>₹<?php echo $row['fine'] ?? 0; ?></td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
    <td colspan="9" class="text-center">
        No borrow records found
    </td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>