<?php
require "config/mail.php";

$result = sendMail(
    "pprasanthkaviya4@gmail.com",   // send to yourself
    "Library Test Email",
    "<h3>✅ Email System Working!</h3><p>This is a test mail from your library system.</p>"
);

if($result)
{
    echo "✅ Mail sent successfully!";
}
else
{
    echo "❌ Mail failed!";
}
?>