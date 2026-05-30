<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

$query = "SELECT * FROM resumes";

$data = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Template 2</title>

<style>

body{
    background:#121212;
    font-family:Arial;
    color:white;
}

.card{
    width:500px;
    background:#1e1e1e;
    margin:auto;
    margin-top:20px;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px black;
}

h2{
    color:#00bfff;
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