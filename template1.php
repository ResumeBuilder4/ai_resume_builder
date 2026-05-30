<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

$query = "SELECT * FROM resumes";

$data = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Template 1</title>

<style>

body{
    background:#e3f2fd;
    font-family:Arial;
}

.card{
    width:500px;
    background:white;
    margin:auto;
    margin-top:20px;
    padding:20px;
    border-left:10px solid blue;
    border-radius:10px;
}

h2{
    color:blue;
}

</style>

</head>

<body>

<?php

while($row=mysqli_fetch_assoc($data))
{

?>

<div class="card">

<h2><?php echo $row['name']; ?></h2>

<p>Email:
<?php echo $row['email']; ?></p>

<p>Phone:
<?php echo $row['phone']; ?></p>

<p>Skills:
<?php echo $row['skills']; ?></p>

<p>Education:
<?php echo $row['education']; ?></p>

<p>Experience:
<?php echo $row['experience']; ?></p>

</div>

<?php

}

?>

</body>
</html>