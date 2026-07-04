<?php
session_start();
include "../config/db.php";
include "navbar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = mysqli_query($conn,
"SELECT br.*, b.title, b.author
 FROM borrow_records br
 JOIN books b ON br.book_id = b.id
 WHERE br.user_id='$user_id'
 ORDER BY br.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#141e30,#243b55);
    color:white;
    font-family:Segoe UI;
}

.container{
    margin-top:30px;
}

h3{
    font-weight:600;
    margin-bottom:20px;
}

.table{
    border-radius:10px;
    overflow:hidden;
}

.status-returned{
    color:#00ff88;
    font-weight:bold;
}

.status-borrowed{
    color:#ffcc00;
    font-weight:bold;
}

.return-librarian{
    background:#ffc107;
    color:black;
    padding:6px 10px;
    border-radius:6px;
    font-size:13px;
    font-weight:600;
}

.returned-btn{
    background:#198754;
    color:white;
    border:none;
    padding:6px 10px;
    border-radius:6px;
}

.empty-row{
    text-align:center;
    padding:20px;
}

</style>

</head>

<body>

<div class="container">

<h3>📖 My Books</h3>

<table class="table table-dark table-bordered table-hover">

<thead>
<tr>
    <th>Book</th>
    <th>Author</th>
    <th>Borrow Date</th>
    <th>Due Date</th>
    <th>Fine</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($sql) > 0) { ?>

<?php while($row = mysqli_fetch_assoc($sql)) { ?>

<tr>

    <td><?php echo $row['title']; ?></td>

    <td><?php echo $row['author']; ?></td>

    <td><?php echo $row['borrow_date']; ?></td>

    <td><?php echo $row['due_date']; ?></td>

    <td>₹<?php echo $row['fine'] ?? 0; ?></td>

    <td>

        <?php if($row['status'] == "returned") { ?>

            <span class="status-returned">
                ✔ Returned
            </span>

        <?php } else { ?>

            <span class="status-borrowed">
                📚 Borrowed
            </span>

        <?php } ?>

    </td>

    <td>

        <?php if($row['status'] == "issued") { ?>

            <span class="return-librarian">
                📚 Return Through Librarian
            </span>

        <?php } else { ?>

            <button class="returned-btn" disabled>
                ✔ Returned
            </button>

        <?php } ?>

    </td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
    <td colspan="7" class="empty-row">
        No books borrowed yet 📚
    </td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>