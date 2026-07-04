<?php
session_start();
include "navbar.php";

if(!isset($_SESSION['librarian_id']))
{
    header("Location: librarian_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Librarian Dashboard</title>

<style>

body{
    margin:0;
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
}

.navbar{
    background:#111827;
    padding:15px 20px;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-right:20px;
}

.content{
    padding:20px;
}

</style>
</head>

<body>



<div class="content">

<h2>
Welcome,
<?php echo $_SESSION['librarian_name']; ?>
</h2>

<p>Librarian Dashboard Ready ✅</p>

</div>

</body>
</html>