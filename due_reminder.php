<?php

include "config/db.php";
include "config/mail.php";

date_default_timezone_set("Asia/Kolkata");

$sql = mysqli_query($conn,"
SELECT
    br.*,
    u.name,
    u.email,
    b.title
FROM borrow_records br
INNER JOIN users u
    ON br.user_id = u.id
INNER JOIN books b
    ON br.book_id = b.id
WHERE br.status='issued'
");

$total_sent = 0;

while($row = mysqli_fetch_assoc($sql))
{
    $today = date("Y-m-d");

    $due_date = $row['due_date'];

    $days_left = floor(
        (strtotime($due_date) - strtotime($today))
        / 86400
    );

    if(in_array($days_left,[3,2,1,0]))
    {
        $user_id = $row['user_id'];
        $name = $row['name'];
        $email = $row['email'];
        $title = $row['title'];

        if($days_left == 0)
        {
            $subject = "📚 Book Due Today";
            $message = "
            <h3>Hello $name</h3>

            <p>Your borrowed book:</p>

            <b>$title</b>

            <p>is due <b>TODAY</b>.</p>

            <p>Please return it to avoid fines.</p>
            ";
        }
        else
        {
            $subject = "📚 Library Due Reminder";

            $message = "
            <h3>Hello $name</h3>

            <p>Your borrowed book:</p>

            <b>$title</b>

            <p>is due in <b>$days_left day(s)</b>.</p>

            <p>Due Date:
            <b>$due_date</b></p>

            <p>Please return it on time.</p>
            ";
        }

        // Send Email
        sendMail(
            $email,
            $subject,
            $message
        );

        // Insert Notification
        mysqli_query($conn,"
        INSERT INTO notifications
        (user_id,message)
        VALUES
        (
            '$user_id',
            '🔔 Reminder: $title due in $days_left day(s)'
        )
        ");

        $total_sent++;
    }
}

echo "✅ Reminder check completed.<br>";
echo "📧 Emails Sent: ".$total_sent;

?>
