<?php
    session_start();
    $conn= mysqli_connect("localhost","root","","simandb");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>