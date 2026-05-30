<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$education = $_POST['education'];
$experience = $_POST['experience'];
$certificate = $_POST['certificate'];
$skills = $_POST['skills'];
$suggestion = "";
if(str_contains($skills,"Java"))
{
$suggestion = "Learn Spring Boot and Advanced Java";
}
elseif(str_contains($skills,"Certificate"))
{
$suggestion = "Add certifications section in your resume";
}
elseif(str_contains($skills,"PHP"))
{
$suggestion = "Learn Laravel and MySQL Optimization";
}

elseif(str_contains($skills,"HTML"))
{
$suggestion = "Learn JavaScript and React";
}

else
{
$suggestion = "Improve communication and technical skills";
}

$education = $_POST['education'];
$experience = $_POST['experience'];
$suggestion ="";
if(isset($_POST['suggestion']) )
{
$suggestion=$_POST['suggestion'];
}

$sql = "INSERT INTO resumes(name,email,phone,address,skills,education,experience,suggestion,certificate)

VALUES('$name','$email','$phone','$address','$skills','$education', 'certificate','$experience','$suggestion')";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Resume Form</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:400px;
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

input, textarea{
    width:90%;
    padding:10px;
    margin-top:10px;
}

button{
    width:95%;
    padding:10px;
    margin-top:15px;
    background:black;
    color:white;
    border:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Resume</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<textarea name="address" placeholder="Address"></textarea>

<input type="text" name="phone" placeholder="Phone Number">

<textarea name="skills" placeholder="Skills"></textarea>

<textarea name="suggestion"placeholder="AI Suggestions"></textarea>

<textarea name="certificate"placeholder="Certificates"></textarea>

<textarea name="education" placeholder="Education"></textarea>

<textarea name="experience" placeholder="Experience"></textarea>

<input type="submit">
<input type="submit" name="submit"
value="Save Resume">


</form>

</div>

</body>

</html>