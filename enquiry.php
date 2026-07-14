<!DOCTYPE html>
<html>

<head>
<title>Student Enquiry</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>


<h1>Student Enquiry Form</h1>


<form action="process.php" method="POST">

<input 
type="text"
name="student_name"
placeholder="Student Name">


<input 
type="text"
name="phone"
placeholder="Phone Number">


<input 
type="email"
name="email"
placeholder="Email">


<input 
type="text"
name="course"
placeholder="Course Interested">


<textarea 
name="message"
placeholder="Message"></textarea>


<button type="submit">
Submit
</button>


</form>


</body>
</html>