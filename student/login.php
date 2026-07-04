<?php
session_start();
include "../config/db.php";

$error = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    /* STEP 1: GET USER BY EMAIL ONLY */
    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    $user = mysqli_fetch_assoc($result);

    /* STEP 2: CHECK USER EXISTS */
    if($user)
    {
        /* STEP 3: BLOCK CHECK */
        if(isset($user['status']) && $user['status'] == 'blocked')
        {
            $error = "❌ Your account is blocked by admin";
        }
        else
        {
            /* STEP 4: PASSWORD VERIFY (IMPORTANT FIX) */
            if(password_verify($password, $user['password']))
            {
                /* SESSION */
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                /* REDIRECT */
                header("Location: dashboard.php");
                exit();
            }
            else
            {
                $error = "❌ Invalid password";
            }
        }
    }
    else
    {
        $error = "❌ Invalid email";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>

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
    width:300px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.error{
    color:red;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="box">

<h2>📚 Student Login</h2>

<?php if($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>