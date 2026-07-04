<?php
session_start();
include "navbar.php"; 
include "../config/db.php";

/* ADMIN CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("❌ Access Denied (Admin Only)");
}

/* SEND NOTIFICATION */
if(isset($_POST['send']))
{
    $user_id = $_POST['user_id'];
    $message = $_POST['message'];

    mysqli_query($conn,
    "INSERT INTO notifications (user_id, message, created_at)
     VALUES ('$user_id', '$message', NOW())");

    echo "<script>
    alert('Notification Sent Successfully');
    window.location='admin_send_notification.php';
    </script>";
}

/* GET STUDENTS */
$users = mysqli_query($conn,
"SELECT id, name FROM users WHERE role='student'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Send Notification</title>

<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    margin:0;
}

.container{
    width:400px;
    margin:50px auto;
    background:#1e293b;
    padding:20px;
    border-radius:10px;
}

h2{
    text-align:center;
}

select, textarea, button{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<h2>📩 Send Notification</h2>

<form method="POST">

<label>Select Student</label>
<select name="user_id" required>
<option value="">-- Select Student --</option>

<?php
while($row = mysqli_fetch_assoc($users))
{
    echo "<option value='{$row['id']}'>{$row['name']}</option>";
}
?>

</select>

<label>Message</label>
<textarea name="message" required></textarea>

<button type="submit" name="send">Send Notification</button>

</form>

</div>

</body>
</html>