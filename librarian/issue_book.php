<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}

$msg = "";

/* ISSUE BOOK */
if(isset($_POST['issue']))
{
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];

    $borrow_date = date("Y-m-d");
    $due_date = date("Y-m-d", strtotime("+14 days"));

    /* CHECK BOOK */
    $book = mysqli_fetch_assoc(
        mysqli_query($conn,
        "SELECT * FROM books WHERE id='$book_id'")
    );

    if($book['available_copies'] <= 0)
    {
        $msg = "❌ No copies available";
    }
    else
    {
        mysqli_query($conn,
        "INSERT INTO borrow_records
        (user_id,book_id,borrow_date,due_date,status,fine)
        VALUES
        ('$user_id','$book_id','$borrow_date','$due_date','issued',0)");

        mysqli_query($conn,
        "UPDATE books
         SET available_copies=available_copies-1
         WHERE id='$book_id'");

        $message =
        "📚 Borrowed: ".$book['title'].
        " (Due: ".$due_date.")";

        mysqli_query($conn,
        "INSERT INTO notifications
        (user_id,message,is_read,created_at)
        VALUES
        ('$user_id','$message',0,NOW())");

        $msg = "✅ Book Issued Successfully";
    }
}

/* STUDENTS */
$students = mysqli_query($conn,
"SELECT * FROM users
 WHERE role='student'
 ORDER BY name");

/* BOOKS */
$books = mysqli_query($conn,
"SELECT * FROM books
 ORDER BY title");
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Book</title>

<script src="https://unpkg.com/html5-qrcode"></script>

<style>

body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
}

.container{
    width:500px;
    margin:40px auto;
    background:#1e293b;
    padding:25px;
    border-radius:12px;
}

select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:6px;
}

button{
    background:#22c55e;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

.msg{
    margin-bottom:15px;
    color:#22c55e;
}

#reader{
    margin-top:15px;
    margin-bottom:20px;
}

</style>
</head>

<body>

<div class="container">

<h2>📖 Issue Book</h2>

<?php if($msg!=""){ ?>
<p class="msg"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST">

<label>Select Student</label>

<select name="user_id" required>

<option value="">
Choose Student
</option>

<?php while($s=mysqli_fetch_assoc($students)){ ?>

<option value="<?php echo $s['id']; ?>">
<?php echo $s['name']; ?>
</option>

<?php } ?>

</select>

<label>Select Book</label>

<select name="book_id" id="book_id" required>

<option value="">
Choose Book
</option>

<?php while($b=mysqli_fetch_assoc($books)){ ?>

<option value="<?php echo $b['id']; ?>">
<?php echo $b['title']; ?>
(Available: <?php echo $b['available_copies']; ?>)
</option>

<?php } ?>

</select>

<h3>📷 Scan Book QR</h3>

<div id="reader"></div>

<button type="submit" name="issue">
Issue Book
</button>

</form>

</div>

<script>

function onScanSuccess(decodedText)
{
    document.getElementById("book_id").value = decodedText;

    alert("Book ID Scanned: " + decodedText);
}

let scanner = new Html5QrcodeScanner(
    "reader",
    {
        fps: 10,
        qrbox: 250
    }
);

scanner.render(onScanSuccess);

</script>

</body>
</html>