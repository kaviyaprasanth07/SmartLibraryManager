<?php
session_start();
include "../config/db.php";

$error = "";
$success = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    /* CHECK IF USER EXISTS */
    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $error = "❌ Email already exists";
    }
    else
    {
        /* INSERT USER */

        // ONLY FIX: hash password before storing
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = mysqli_query($conn,
        "INSERT INTO users (name, email, password, role, status)
        VALUES ('$name', '$email', '$hashedPassword', 'student', 'active')");

        if($query)
        {
            $success = "✅ Registration successful. You can login now.";
        }
        else
        {
            $error = "❌ Registration failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Register</title>

<style>
body{
    margin:0;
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
    padding:25px;
    border-radius:10px;
    width:320px;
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

.success{
    color:lightgreen;
}
</style>

</head>

<body>

<div class="box">

<h2>📝 Student Register</h2>

<?php if($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<?php if($success != "") { ?>
    <p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<p style="text-align:center;margin-top:10px;">
Already have account? <a href="login.php" style="color:cyan;">Login</a>
</p>

</div>

</body>
</html>