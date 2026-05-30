<?php
include 'db.php';

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $skills = $_POST['skills'];
    $education = $_POST['education'];

    $query = "INSERT INTO resumes(name,email,skills,education)
    VALUES('$name','$email','$skills','$education')";

    mysqli_query($conn,$query);

    echo "<script>alert('Resume Saved Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Resume</title>

<style>
body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:400px;
    background:white;
    padding:20px;
    margin:auto;
    margin-top:50px;
    border-radius:10px;
}

input, textarea{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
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

<form method="POST">

<input type="text" name="name" placeholder="Full Name">

<input type="text" name="email" placeholder="Email">

<textarea name="skills" placeholder="Skills"></textarea>

<textarea name="education" placeholder="Education"></textarea>

<button name="save">Save Resume</button>

</form>

</div>

</body>
</html>