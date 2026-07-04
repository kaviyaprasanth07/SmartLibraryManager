<?php
session_start();
include "../config/db.php";
include "navbar.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

/* DELETE USER */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];
    mysqli_query($conn,
    "DELETE FROM users WHERE id='$id'");

    header("Location: admin_users.php");
    exit();
}

/* BLOCK USER */
if(isset($_GET['block']))
{
    $id = $_GET['block'];

    mysqli_query($conn,
    "UPDATE users
     SET status='blocked'
     WHERE id='$id'");

    header("Location: admin_users.php");
    exit();
}

/* UNBLOCK USER */
if(isset($_GET['unblock']))
{
    $id = $_GET['unblock'];

    mysqli_query($conn,
    "UPDATE users
     SET status='active'
     WHERE id='$id'");

    header("Location: admin_users.php");
    exit();
}

/* GET STUDENTS */
$users = mysqli_query($conn,
"SELECT *
 FROM users
 WHERE role='student'
 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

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

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #444;
    padding:12px;
    text-align:center;
}

button{
    padding:8px 12px;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

.delete{
    background:red;
    color:white;
}

.block{
    background:orange;
    color:white;
}

.unblock{
    background:green;
    color:white;
}
</style>

</head>

<body>

<div class="container">

<h2>👥 Manage Users</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($users) > 0)
{
    while($u = mysqli_fetch_assoc($users))
    {
?>

<tr>

<td><?php echo $u['id']; ?></td>

<td><?php echo $u['name']; ?></td>

<td><?php echo $u['email']; ?></td>

<td><?php echo $u['status']; ?></td>

<td>

<?php if($u['status'] == 'blocked') { ?>

<a href="?unblock=<?php echo $u['id']; ?>">
<button class="unblock">
Unblock
</button>
</a>

<?php } else { ?>

<a href="?block=<?php echo $u['id']; ?>">
<button class="block">
Block
</button>
</a>

<?php } ?>

<a href="?delete=<?php echo $u['id']; ?>"
onclick="return confirm('Delete user?')">
<button class="delete">
Delete
</button>
</a>

</td>

</tr>

<?php
    }
}
else
{
    echo "<tr>
            <td colspan='5'>
            No students found
            </td>
          </tr>";
}
?>

</table>

</div>

</body>
</html>