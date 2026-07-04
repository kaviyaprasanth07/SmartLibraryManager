<?php
session_start();
include "../config/db.php";

/* FIXED ADMIN CREDENTIALS */
$ADMIN_EMAIL = "pprasanthkaviya4@gmail.com";
$ADMIN_PASSWORD = "12345";

$error = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email == $ADMIN_EMAIL && $password == $ADMIN_PASSWORD)
    {
        /* SESSION FIX (MOST IMPORTANT PART) */
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_email'] = $email;

        // 🔥 THIS LINE FIXES YOUR PROBLEM
        $_SESSION['role'] = "admin";

        header("Location: admin_dashboard.php");
        exit();
    }
    else
    {
        $error = "❌ Invalid admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#1e293b;
    padding:30px;
    border-radius:10px;
    width:300px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}

.error{
    color:red;
}
</style>

</head>

<body>

<div class="box">

<h2>🔐 Admin Login</h2>

<?php if($error != "") { ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Admin Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>