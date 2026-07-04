<?php
session_start();
include "navbar.php";
include "../config/db.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

/* ADD BOOK */
if(isset($_POST['add_book']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $isbn = $_POST['isbn'];
    $copies = $_POST['copies'];

    mysqli_query($conn,
    "INSERT INTO books(title,author,category,isbn,total_copies,available_copies)
     VALUES('$title','$author','$category','$isbn','$copies','$copies')");
}

/* DELETE BOOK */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM books WHERE id='$id'");
    header("Location: admin_books.php");
    exit();
}

/* GET BOOKS */
$books = mysqli_query($conn,"SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Books</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;margin:0;}
.container{padding:20px;}
input,button{padding:10px;margin:5px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #444;padding:10px;text-align:center;}
button{background:green;color:white;border:none;cursor:pointer;}
.delete{background:red;}
</style>
</head>
<body>

<div class="container">

<h2>📚 Manage Books</h2>

<!-- ADD BOOK FORM -->
<form method="POST">

<input type="text" name="title" placeholder="Title" required>
<input type="text" name="author" placeholder="Author" required>
<input type="text" name="category" placeholder="Category" required>
<input type="text" name="isbn" placeholder="ISBN" required>
<input type="number" name="copies" placeholder="Total Copies" required>

<button name="add_book">Add Book</button>

</form>

<!-- BOOK LIST -->
<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>ISBN</th>
<th>Copies</th>
<th>Action</th>
</tr>

<?php while($b = mysqli_fetch_assoc($books)) { ?>

<tr>
<td><?php echo $b['id']; ?></td>
<td><?php echo $b['title']; ?></td>
<td><?php echo $b['author']; ?></td>
<td><?php echo $b['category']; ?></td>
<td><?php echo $b['isbn']; ?></td>
<td><?php echo $b['total_copies']; ?></td>

<td>
<a href="?delete=<?php echo $b['id']; ?>"
   onclick="return confirm('Delete book?')">
   <button class="delete">Delete</button>
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>