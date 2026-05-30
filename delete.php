<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

$id = $_GET['id'];

$query = "DELETE FROM resumes WHERE id='$id'";

mysqli_query($conn,$query);

header("location:view_resume.php");

?>