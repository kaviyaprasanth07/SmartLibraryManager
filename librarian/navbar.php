<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
?>

<style>

.navbar{
    background:#111827;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:white;
    font-size:22px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-size:15px;
}

.menu a:hover{
    color:#00c6ff;
}

</style>

<div class="navbar">

    <div class="logo">
        📚 Librarian Panel
    </div>

    <div class="menu">

        <a href="librarian_dashboard.php">Dashboard</a>

        <a href="manage_books.php">Books</a>

        <a href="issue_book.php">Issue</a>

        <a href="return_book.php">Return</a>

        <a href="borrow_records.php">Records</a>

        <a href="overdue_books.php">Overdue</a>

        <a href="send_notification.php">Notify</a>

        <a href="librarian_logout.php" style="color:red;">
    Logout
</a>

    </div>

</div>