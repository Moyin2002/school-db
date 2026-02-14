<?php
$host = "localhost";
$user = "root";
$pass = ""; // change if your MySQL has a password
$db = "school_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
