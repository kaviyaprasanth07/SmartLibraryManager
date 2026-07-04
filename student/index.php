<!DOCTYPE html>
<html>
<head>
<title>Student Home</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#141e30,#243b55);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.box{
    text-align:center;
    background:rgba(255,255,255,0.1);
    padding:40px;
    border-radius:15px;
    backdrop-filter:blur(10px);
}

h1{
    font-size:40px;
}

.btn{
    display:inline-block;
    padding:12px 25px;
    margin:10px;
    border-radius:8px;
    text-decoration:none;
    color:white;
}

.login{
    background:#00c6ff;
}

.register{
    background:#ff9800;
}
</style>

</head>

<body>

<div class="box">

<h1>📚 Library System</h1>
<p>Welcome Student 👋</p>

<!-- IMPORTANT LINKS -->
<a href="login.php" class="btn login">🔐 Login</a>
<a href="register.php" class="btn register">📝 Register</a>

</div>

</body>
</html>