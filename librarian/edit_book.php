<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

if(!isset($_GET['id']))
{
    die("Invalid Book ID");
}

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM books WHERE id='$id'");

if(mysqli_num_rows($result)==0)
{
    die("Book Not Found");
}

$book = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $copies = $_POST['available_copies'];

    mysqli_query($conn,
    "UPDATE books
     SET title='$title',
         author='$author',
         available_copies='$copies'
     WHERE id='$id'");

    header("Location: manage_books.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>

<style>
body{
    font-family:Segoe UI;
    background:#0f172a;
    color:white;
}

.container{
    width:500px;
    margin:40px auto;
    background:#1e293b;
    padding:20px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:10px 20px;
}
</style>
</head>

<body>

<div class="container">

<h2>✏ Edit Book</h2>

<form method="POST">

<label>Book Title</label>
<input type="text"
name="title"
value="<?php echo $book['title']; ?>"
required>

<label>Author</label>
<input type="text"
name="author"
value="<?php echo $book['author']; ?>"
required>

<label>Available Copies</label>
<input type="number"
name="available_copies"
value="<?php echo $book['available_copies']; ?>"
required>

<button type="submit" name="update">
Update Book
</button>

</form>

</div>

</body>
</html>