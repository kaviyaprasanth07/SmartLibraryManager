<!DOCTYPE html>
<html>
<head>
<title>Library System</title>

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

.container{
    text-align:center;
}

h1{
    font-size:40px;
    margin-bottom:10px;
}

p{
    color:#ccc;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    padding:12px 25px;
    margin:10px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);
}

.login{
    background:#00c6ff;
    color:white;
}

.register{
    background:#ff9800;
    color:white;
}

.card{
    background:rgba(255,255,255,0.1);
    padding:30px;
    border-radius:15px;
    backdrop-filter:blur(10px);
    box-shadow:0 0 20px rgba(0,0,0,0.3);
}
</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>📚 Library Management System</h1>

<p>Manage books, borrow, return & track your reading journey</p>

<!-- BUTTONS -->
<a href="student/login.php" class="btn login">🔐 Login</a>

<a href="student/register.php" class="btn register">📝 Register</a>

</div>

</div>

</body>
</html>