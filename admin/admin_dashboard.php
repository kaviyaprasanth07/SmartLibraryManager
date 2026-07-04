<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

/* ================= STATS ================= */

$total_users = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM users WHERE role='user'"))['c'];

$total_books = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM books"))['c'];

$borrowed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM borrow_records WHERE status='issued'"))['c'];

$returned = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM borrow_records WHERE status='returned'"))['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ===== BODY ===== */
body{
    margin:0;
    font-family:Segoe UI;
    background:#0f172a;
    color:white;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#111827;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin:0 10px;
}

.navbar a:hover{
    color:#00c6ff;
}

/* ===== CARDS ===== */
.row{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    padding:20px;
}

.card{
    flex:1;
    min-width:200px;
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    text-align:center;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

/* ===== CHART BOX ===== */
.chart-box{
    width:400px;
    margin:20px auto;
    background:#1e293b;
    padding:20px;
    border-radius:12px;
}

h2{padding:20px;margin:0;}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">

    <div><b>📚 Admin Panel</b></div>

    <div>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_books.php">Books</a>
        <a href="admin_borrows.php">Borrows</a>
        <a href="admin_users.php">Users</a>
        <a href="admin_overdue.php">Overdue</a>
        <a href="admin_send_notification.php">Notify</a>
        <a href="logout.php" style="color:red;">Logout</a>
    </div>

</div>

<!-- ================= TITLE ================= -->
<h2>🛠 Admin Dashboard</h2>

<!-- ================= STATS ================= -->
<div class="row">

    <div class="card">👥 Users<br><h3><?php echo $total_users; ?></h3></div>

    <div class="card">📚 Books<br><h3><?php echo $total_books; ?></h3></div>

    <div class="card">📖 Borrowed<br><h3><?php echo $borrowed; ?></h3></div>

    <div class="card">🔁 Returned<br><h3><?php echo $returned; ?></h3></div>

</div>

<!-- ================= CHART ================= -->
<div class="chart-box">
    <h3 style="text-align:center;">📊 Borrow vs Return</h3>
    <canvas id="chart"></canvas>
</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: ['Borrowed (Issued)', 'Returned'],
        datasets: [{
            data: [<?php echo $borrowed; ?>, <?php echo $returned; ?>],
            backgroundColor: ['orange', 'green']
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</body>
</html>