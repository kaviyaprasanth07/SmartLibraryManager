<?php
session_start();

/* DATABASE */
include "../config/db.php";

/* NAVBAR */
include "navbar.php";

/* LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

/* =========================
   BASIC STATS (FIXED)
========================= */

$total_books = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM books"))['c'];

/* FIXED: issued = borrowed */
$borrowed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c 
 FROM borrow_records 
 WHERE user_id='$user_id' 
 AND status='issued'"))['c'];

/* FIXED: returned */
$returned = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c 
 FROM borrow_records 
 WHERE user_id='$user_id' 
 AND status='returned'"))['c'];

$notify_count = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c 
 FROM notifications 
 WHERE user_id='$user_id' 
 AND is_read=0"))['c'];

/* =========================
   PROGRESS
========================= */

$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c 
 FROM borrow_records 
 WHERE user_id='$user_id'"))['c'];

$progress = ($total > 0) ? round(($returned / $total) * 100) : 0;

/* =========================
   INSIGHTS
========================= */

$cat = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT b.category, COUNT(*) as c
 FROM borrow_records br
 JOIN books b ON br.book_id = b.id
 WHERE br.user_id='$user_id'
 GROUP BY b.category
 ORDER BY c DESC
 LIMIT 1"));

$top_category = $cat['category'] ?? "N/A";

$days = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(DATEDIFF(CURDATE(), borrow_date)) as total_days
 FROM borrow_records
 WHERE user_id='$user_id'"))['total_days'];

$fine_data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(fine) as total_fine
 FROM borrow_records
 WHERE user_id='$user_id'"));

$fine = $fine_data['total_fine'] ?? 0;

/* =========================
   BADGES
========================= */

$badges = [];

if($total >= 1) $badges[] = "📘 First Borrow";
if($total >= 5) $badges[] = "📚 Book Worm";
if($total >= 10) $badges[] = "🔥 Active Reader";
if($returned >= 10) $badges[] = "🏆 Top Reader";

/* =========================
   NOTIFICATIONS
========================= */

$notifications = mysqli_query($conn,
"SELECT * FROM notifications 
 WHERE user_id='$user_id'
 ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Segoe UI;
    background: linear-gradient(135deg,#141e30,#243b55);
    color:white;
}

h2,p{color:white;}

.card-box{
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 20px;
    text-align:center;
    transition:0.3s;
}

.card-box:hover{
    transform: translateY(-8px);
}

.progress-bar{
    height: 22px;
    background: linear-gradient(90deg,#00c6ff,#0072ff);
    border-radius: 10px;
    color:white;
    font-size:12px;
    text-align:center;
    line-height:22px;
}

.badge-box{
    background: linear-gradient(135deg,#ff9800,#ff5722);
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    text-align:center;
}

.toast-box{
    position: fixed;
    top: 15px;
    right: 15px;
    z-index:9999;
}

.toast{
    background:#222;
    padding:10px 15px;
    margin-bottom:8px;
    border-radius:8px;
    animation: slide 0.5s ease;
}

@keyframes slide{
    from{transform:translateX(100%); opacity:0;}
    to{transform:translateX(0); opacity:1;}
}

</style>
</head>

<body>

<div class="container mt-3">

<h2>📊 Student Dashboard</h2>
<p>Welcome back 👋 Track your library activity</p>

<!-- STATS -->
<div class="row mt-3">

<div class="col-md-3 mb-2">
<div class="card-box">📚<h4><?php echo $total_books; ?></h4><p>Total Books</p></div>
</div>

<div class="col-md-3 mb-2">
<div class="card-box">📖<h4><?php echo $borrowed; ?></h4><p>Borrowed</p></div>
</div>

<div class="col-md-3 mb-2">
<div class="card-box">🔁<h4><?php echo $returned; ?></h4><p>Returned</p></div>
</div>

<div class="col-md-3 mb-2">
<div class="card-box">🔔<h4><?php echo $notify_count; ?></h4><p>Notifications</p></div>
</div>

</div>

<!-- PROGRESS -->
<div class="card-box mt-3">

<h5>📊 Reading Progress</h5>

<div style="background:#ddd;border-radius:10px;">
<div class="progress-bar" style="width:<?php echo $progress; ?>%">
<?php echo $progress; ?>%
</div>
</div>

<p class="mt-2">
Total: <?php echo $total; ?> |
Returned: <?php echo $returned; ?>
</p>

</div>

<!-- INSIGHTS -->
<div class="row mt-3">

<div class="col-md-4">
<div class="card-box">📚 Top Category<br><h4><?php echo $top_category; ?></h4></div>
</div>

<div class="col-md-4">
<div class="card-box">📅 Reading Days<br><h4><?php echo $days ?? 0; ?></h4></div>
</div>

<div class="col-md-4">
<div class="card-box">💰 Fine<br><h4>₹<?php echo $fine; ?></h4></div>
</div>

</div>

<!-- BADGES -->
<div class="card-box mt-3">

<h5>🏆 My Badges</h5>

<div class="row">

<?php if(count($badges) > 0){ ?>
    <?php foreach($badges as $b){ ?>
        <div class="col-md-3 mb-2">
            <div class="badge-box"><?php echo $b; ?></div>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>No badges yet 📘 Start borrowing books</p>
<?php } ?>

</div>

</div>

<!-- NOTIFICATIONS -->
<div class="toast-box">

<?php while($n = mysqli_fetch_assoc($notifications)){ ?>
    <div class="toast">
        🔔 <?php echo $n['message']; ?>
    </div>
<?php } ?>

</div>

</div>

<script>
setTimeout(()=>{
document.querySelectorAll('.toast').forEach(t=>{
t.style.display="none";
});
},4000);
</script>

</body>
</html>