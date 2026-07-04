<?php
include "navbar.php";

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'"));

// safe fine query
$fine_result = mysqli_query($conn,
"SELECT SUM(amount) as total FROM fines WHERE paid='No'");

$fine = mysqli_fetch_assoc($fine_result)['total'];
?>

<div class="container mt-4">

<div class="card p-4 shadow">

<h3>👤 Profile</h3>

<p><b>Name:</b> <?php echo $user['name']; ?></p>
<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>Role:</b> <?php echo $user['role']; ?></p>

<hr>

<h4>💰 Pending Fine: ₹<?php echo $fine ?? 0; ?></h4>

</div>

</div>