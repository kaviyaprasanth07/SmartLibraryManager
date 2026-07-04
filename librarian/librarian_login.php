<?php
session_start();
include "../config/db.php";

$error = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users
     WHERE email='$email'
     AND role='librarian'
     AND status='active'");

    if(mysqli_num_rows($query) > 0)
    {
        $user = mysqli_fetch_assoc($query);

        if($password == $user['password'])
        {
            $_SESSION['librarian_id'] = $user['id'];
            $_SESSION['librarian_name'] = $user['name'];
            $_SESSION['role'] = 'librarian';

            header("Location: librarian_dashboard.php");
            exit();
        }
        else
        {
            $error = "❌ Invalid Password";
        }
    }
    else
    {
        $error = "❌ Librarian Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Librarian Login</title>

<style>

body{
    margin:0;
    background:#0f172a;
    font-family:Segoe UI;
}

.login-box{
    width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#1d4ed8;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}

</style>
</head>

<body>

<div class="login-box">

<h2>📚 Librarian Login</h2>

<?php if($error!=""){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit" name="login">
Login
</button>

</form>

</div>

</body>
</html>