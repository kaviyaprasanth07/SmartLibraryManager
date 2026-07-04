<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*
|--------------------------------------------------------------------------
| PHPMailer Library Paths
|--------------------------------------------------------------------------
| Using __DIR__ ensures correct path from config folder
*/

require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

/*
|--------------------------------------------------------------------------
| SEND MAIL FUNCTION
|--------------------------------------------------------------------------
*/

function sendMail($to, $subject, $message)
{
    $mail = new PHPMailer(true);

    try {

        // SMTP CONFIG
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // 🔴 CHANGE THIS TO YOUR EMAIL
        $mail->Username = 'pprasanthkaviya4@gmail.com';

        // 🔴 USE APP PASSWORD (NOT NORMAL PASSWORD)
        $mail->Password = 'evfhowlngpqrjcxm';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // SENDER
        $mail->setFrom('pprasanthkaviya4@gmail.com', 'Library Management System');

        // RECEIVER
        $mail->addAddress($to);

        // CONTENT
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        // SEND MAIL
        $mail->send();

        return true;

    } catch (Exception $e) {

        // Optional debug (you can remove later)
        echo "Mail Error: " . $mail->ErrorInfo;

        return false;
    }
}
?>