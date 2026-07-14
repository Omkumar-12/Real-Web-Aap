<?php

include "config/db.php";


$name = $_POST['student_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$course = $_POST['course'];
$message = $_POST['message'];


if(empty($name) || empty($phone) || empty($course))
{
    die("Please fill required fields");
}



$sql = "INSERT INTO enquiries
(student_name,phone,email,course,message)

VALUES

('$name','$phone','$email','$course','$message')";


if(mysqli_query($conn,$sql))
{

echo "
<h2>
Enquiry Submitted Successfully
</h2>

<a href='index.php'>
Go Home
</a>

";

}
else
{
echo "Error";
}

?>