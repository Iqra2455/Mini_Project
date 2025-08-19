<?php

$host = "localhost";
$user = "root";
$pass = "";
$db_name ="mini_project";

$conn = mysqli_connect($host, $user, $pass, $db_name);

// check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>