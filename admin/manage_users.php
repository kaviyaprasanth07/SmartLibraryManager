<?php
session_start();

/* DATABASE CONNECTION */
include "../config/db.php";

/* NAVBAR */
include "navbar.php";

/* GET USERS */
$result = mysqli_query($conn, "SELECT id, name, email, status FROM users");

if(!$result){
    die("Error: " . mysqli_error($conn));
}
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
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:#1e293b;
}

th, td{
    border:1px solid #334155;
    padding:10px;
    text-align:center;
}

h2{
    padding:15px;
}
</style>

</head>

<body>

<h2>👥 Manage Users</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
</tr>

<?php
$found = false;

while($row = mysqli_fetch_assoc($result))
{
    $found = true;

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['status']}</td>
    </tr>";
}

if(!$found)
{
    echo "<tr><td colspan='4'>❌ No users found</td></tr>";
}
?>

</table>

</body>
</html>