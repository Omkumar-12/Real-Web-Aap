<?php

include "config/db.php";

$result=mysqli_query(
$conn,
"SELECT * FROM enquiries ORDER BY id DESC"
);

?>


<!DOCTYPE html>

<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<h1>
Student Enquiry Dashboard
</h1>


<table>


<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Course</th>
<th>Date</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['student_name']; ?>
</td>


<td>
<?php echo $row['phone']; ?>
</td>


<td>
<?php echo $row['email']; ?>
</td>


<td>
<?php echo $row['course']; ?>
</td>


<td>
<?php echo $row['created_at']; ?>
</td>


</tr>


<?php

}

?>


</table>


</body>

</html>