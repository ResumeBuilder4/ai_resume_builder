<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

$id = $_GET['id'];

$query = "SELECT * FROM resumes WHERE id='$id'";

$data = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($data);

?>

<form method="POST">

<input type="text" name="name"
value="<?php echo $row['name']; ?>">

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<button type="submit" name="update">
Update
</button>

</form>

<?php

if(isset($_POST['update']))
{

$name = $_POST['name'];

$email = $_POST['email'];

$update = "UPDATE resumes SET

name='$name',
email='$email'

WHERE id='$id'";

mysqli_query($conn,$update);

header("location:view_resume.php");

}

?>