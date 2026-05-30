<?php

$conn = mysqli_connect("localhost","root","","resume_builder");

if(isset($_GET['search']))
{

$search = $_GET['search'];

$query = "SELECT * FROM resumes
WHERE name LIKE '%$search%'";

}
else
{

$query = "SELECT * FROM resumes";

}

$data = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>View Resume</title>
<style>

body{
    background:#121212;
    color:white;
    font-family:Arial;
}

.card{
    width:400px;
    background:#1e1e1e;
    padding:20px;
    margin:20px auto;
    border-radius:10px;
    box-shadow:0 0 10px black;
}

h2{
    color:#00bfff;
}

button{
    padding:10px;
    background:#00bfff;
    color:white;
    border:none;
    border-radius:5px;
}

progress{
    width: 100%;
    height: 20%;
}

@media (max-width:600px)
{
.card{
 width:90%;
}
}

.bar{
    width:100%;
    height:20px;
    background:#ccc;
    border-radius:10px;
}

.fill{
    width:80%;
    height:20px;
    background:green;
    border-radius:10px;
}

</style>

</head>

<body>

<form method="GET" align="center">

<input type="text" name="search"
placeholder="Search Resume">

<button type="submit">
Search
</button>

</form>

<h1 align="center">Saved Resumes</h1>

<?php

while($row=mysqli_fetch_assoc($data))
{

?>

<div class="card">

<h2><?php echo $row['name']; ?></h2>

<p><b>Email:</b> <?php echo $row['email']; ?></p>

<p><b>Phone:</b> <?php echo $row['phone']; ?></p>

<p><b>Address:</b> <?php echo $row['address']; ?></p>

<p><b>Skills:</b> <?php echo $row['skills']; ?></p>

<div class="bar">
<div class="fill"></div>
</div>   



<?php

$score = 0;

if(!empty($row['name']))
{
$score += 20;
}

if(!empty($row['skills']))
{
$score += 20;
}

if(!empty($row['education']))
{
$score += 20;
}

if(!empty($row['experience']) && $row['experience'] != "0")
{
$score += 20;
}

if(isset($row['certificate']) && !empty($row['certificate']))
{
$score += 20;
}

?>

<p><b>Resume Score:</b>

<?php echo $score; ?>%</p>

<p><b>Education:</b> <?php echo $row['education']; ?></p>

<p><b>Certificates:</b>

<?php echo $row['certificate']; ?></p>

<p><b>Experience:</b> <?php echo $row['experience']; ?></p>

<p><b>AI Suggestion:</b> 
<?php echo isset($row['suggestion']) ? 
$row['suggestion'] : ''; ?>

<a href="edit.php?id=<?php echo $row['id']; ?>">

<button>Edit</button>

</a>

<a href="delete.php?id=<?php echo $row['id']; ?>">

<button>Delete</button>

</a>

</div>

<?php

}

?>

</body>
</html>