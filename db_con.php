<?php
function con()
{
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "DB123";

    $conn = mysqli_connect($host, $user, $pass, $db);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    return $conn;
}
