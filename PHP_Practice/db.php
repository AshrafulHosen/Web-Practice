<?php
$connection = mysqli_connect("localhost", "root", "", "practice_db");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>