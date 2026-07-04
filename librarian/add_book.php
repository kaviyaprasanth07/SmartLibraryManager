<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

include "navbar.php";

$msg = "";

/* ADD BOOK */
if (isset($_POST['add_book']))
{
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $total = intval($_POST['total']);

    mysqli_query(
        $conn,
        "INSERT INTO books
        (title, author, category, isbn, total_copies, available_copies)
        VALUES
        ('$title', '$author', '$category', '$isbn', '$total', '$total')"
    );

    $msg = "✅ Book Added Successfully";
}

/* GET BOOKS */
$books = mysqli_query($conn,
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

/* FORM */
.form-box{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.form-box input{
    padding:12px;
    border:none;
    border-radius:6px;
    width:180px;
}

.form-box button{
    background:#16a34a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

.form-box button:hover{
    background:#15803d;
}

.msg{
    color:#22c55e;
    margin-bottom:15px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:#111827;
}

th{
    background:#1e293b;
}

th, td{
    border:1px solid #334155;
    padding:14px;
    text-align:center;
}

.delete-btn{
    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

</style>
</head>

<body>

<div class="container">

<h2>📚 Manage Books</h2>

<?php if($msg!=""){ ?>
<p class="msg"><?php echo $msg; ?></p>
<?php } ?>

<!-- ADD BOOK FORM -->
<form method="POST" class="form-box">

<input
type="text"
name="title"
placeholder="Title"
required>

<input
type="text"
name="author"
placeholder="Author"
required>

<input
type="text"
name="category"
placeholder="Category">

<input
type="text"
name="isbn"
placeholder="ISBN">

<input
type="number"
name="total"
placeholder="Total Copies"
required>

<button type="submit" name="add_book">
➕ Add Book
</button>

</form>

<!-- BOOKS TABLE -->
<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>ISBN</th>
    <th>Copies</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($books))
{
?>
<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['isbn']; ?></td>
<td><?php echo $row['total_copies']; ?></td>

</tr>
<?php
}
?>

</table>

</div>

</body>
</html>