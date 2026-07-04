<?php

/* DATABASE SETTINGS */
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "library_management";

/* CONNECTION */
$conn = mysqli_connect($host, $user, $pass, $dbname);

/* CHECK CONNECTION */
if (!$conn) {
    die("❌ Connection Failed: " . mysqli_connect_error());
}

?>