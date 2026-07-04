<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<style>

/* ===== NAVBAR (same as your dashboard) ===== */
.navbar{
    background:#111827;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
    font-family:Segoe UI;
}

/* LEFT TITLE */
.navbar .title{
    font-weight:bold;
    font-size:25px;
  
}

/* MENU LINKS */
.navbar .menu a{
    color:white;
    text-decoration:none;
    margin:0 10px;
    font-size:14px;
    padding:6px 10px;
    border-radius:6px;
}

/* HOVER EFFECT */
.navbar .menu a:hover{
    background:#1f2937;
}

/* LOGOUT */
.navbar .logout{
    color:red;
    font-weight:bold;
}

</style>

<div class="navbar">

    <!-- LEFT -->
    <div class="title">
        📚 Admin Panel
    </div>

    <!-- MENU -->
    <div class="menu">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_books.php">Books</a>
        <a href="admin_borrows.php">Borrows</a>
        <a href="admin_users.php">Users</a>
        <a href="admin_overdue.php">Overdue</a>
        <a href="admin_send_notification.php">Notify</a>
    </div>

    <!-- RIGHT -->
    <div>
        <?php if(isset($_SESSION['admin_email'])) { ?>
            👤 <?php echo $_SESSION['admin_email']; ?>
            &nbsp; | &nbsp;
            <a class="logout" href="logout.php">Logout</a>
        <?php } ?>
    </div>

</div>