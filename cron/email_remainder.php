<?php
include "../config/db.php";
require "../config/mail.php";

/*
    MULTI-STAGE LIBRARY REMINDER SYSTEM
*/

// today
$today = date("Y-m-d");

// due dates
$threeDays = date("Y-m-d", strtotime("+3 days"));
$twoDays   = date("Y-m-d", strtotime("+2 days"));
$oneDay    = date("Y-m-d", strtotime("+1 day"));

/*
    1. 3 DAYS BEFORE
*/
sendReminder($conn, $threeDays, "📚 3 Days Left to Return Your Book", 
"You have 3 days left to return your book");

/*
    2. 2 DAYS BEFORE
*/
sendReminder($conn, $twoDays, "📚 2 Days Left to Return Your Book", 
"You have 2 days left to return your book");

/*
    3. 1 DAY BEFORE
*/
sendReminder($conn, $oneDay, "⚠️ Book Due Tomorrow", 
"Your book is due tomorrow");

/*
    4. OVERDUE (TODAY OR BEFORE)
*/
sendOverdueReminder($conn, $today);



// ================= FUNCTIONS =================

function sendReminder($conn, $date, $subject, $msgText)
{
    $query = "
    SELECT br.*, u.email, b.title
    FROM borrow_records br
    JOIN users u ON br.user_id = u.id
    JOIN books b ON br.book_id = b.id
    WHERE br.status = 'Borrowed'
    AND br.due_date = '$date'
    ";

    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result))
    {
        $email = $row['email'];
        $book  = $row['title'];
        $due   = $row['due_date'];

        $message = "
            <h3>📚 Library Reminder</h3>
            <p>$msgText</p>
            <p><b>Book:</b> $book</p>
            <p><b>Due Date:</b> $due</p>
        ";

        sendMail($email, $subject, $message);
    }
}


function sendOverdueReminder($conn, $today)
{
    $query = "
    SELECT br.*, u.email, b.title
    FROM borrow_records br
    JOIN users u ON br.user_id = u.id
    JOIN books b ON br.book_id = b.id
    WHERE br.status = 'Borrowed'
    AND br.due_date <= '$today'
    ";

    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result))
    {
        $email = $row['email'];
        $book  = $row['title'];
        $due   = $row['due_date'];

        $message = "
            <h3>⛔ OVERDUE NOTICE</h3>
            <p>Your book is <b>overdue</b></p>
            <p><b>Book:</b> $book</p>
            <p><b>Due Date:</b> $due</p>
            <p>Please return it immediately to avoid penalty.</p>
        ";

        sendMail($email, "⛔ Overdue Book Alert", $message);
    }
}
?>