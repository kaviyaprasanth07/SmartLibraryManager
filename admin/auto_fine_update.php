<?php
session_start();
include "../config/db.php";

/* ADMIN CHECK */
if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.php");
    exit();
}

/* FINE PER DAY */
$fine_per_day = 2;

/* UPDATE FINE FOR ALL RECORDS */
$update = mysqli_query($conn,
"UPDATE borrow_records
SET fine =
CASE
    WHEN status = 'returned' THEN
        GREATEST(DATEDIFF(return_date, due_date), 0) * $fine_per_day
    ELSE
        GREATEST(DATEDIFF(CURDATE(), due_date), 0) * $fine_per_day
END
");

/* OPTIONAL: MARK OVERDUE */
mysqli_query($conn,
"UPDATE borrow_records
SET status = 'issued'
WHERE status = 'issued'
AND due_date < CURDATE()"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Fine Update</title>
</head>

<body style="background:#0f172a;color:white;font-family:Arial;">

<div style="text-align:center;margin-top:50px;">

<?php if($update) { ?>

    <div style="
        background:#1e293b;
        padding:20px;
        width:300px;
        margin:auto;
        border-radius:10px;
        color:#00ff88;
    ">
        ✅ Fine updated successfully!
    </div>

<?php } else { ?>

    <div style="
        background:#1e293b;
        padding:20px;
        width:300px;
        margin:auto;
        border-radius:10px;
        color:red;
    ">
        ❌ Failed to update fine!
    </div>

<?php } ?>

<br><br>

<a href="admin_dashboard.php" style="color:#00c6ff;">⬅ Back to Dashboard</a>

</div>

</body>
</html>