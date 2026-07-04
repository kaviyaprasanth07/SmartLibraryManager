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

/* SEND NOTIFICATION */
if(isset($_POST['send']))
{
    $user_id = $_POST['user_id'];
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    mysqli_query($conn,
    "INSERT INTO notifications
    (user_id,message,is_read,created_at)
    VALUES
    ('$user_id','$message',0,NOW())");

    $msg = "✅ Notification Sent Successfully";
}

/* STUDENTS */
$students = mysqli_query($conn,
"SELECT * FROM users
 WHERE role='student'
 ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
<title>Send Notification</title>

<style>

body{
    margin:0;
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
}

.container{
    width:600px;
    margin:40px auto;
    background:#1e293b;
    padding:25px;
    border-radius:12px;
}

h2{
    margin-bottom:20px;
}

select,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:6px;
}

textarea{
    height:120px;
    resize:none;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

.success{
    background:#14532d;
    color:#bbf7d0;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
}

</style>
</head>

<body>

<div class="container">

<h2>📢 Send Notification</h2>

<?php if($msg!=""){ ?>
<div class="success">
<?php echo $msg; ?>
</div>
<?php } ?>

<form method="POST">

<label>Select Student</label>

<select name="user_id" required>

<option value="">
Choose Student
</option>

<?php while($row=mysqli_fetch_assoc($students)){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['name']; ?> (<?php echo $row['email']; ?>)
</option>

<?php } ?>

</select>

<label>Message</label>

<textarea
name="message"
placeholder="Enter notification message..."
required></textarea>

<button type="submit" name="send">
Send Notification
</button>

</form>

</div>

</body>
</html>