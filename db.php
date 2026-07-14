<?php
// Registered Email: yourname@example.com

$host = "localhost";
$user = "root";
$password = "";
$db = "student_enquiry";

$conn = mysqli_connect($host,$user,$password,$db);

if(!$conn){
    die("Database connection failed");
}
?>