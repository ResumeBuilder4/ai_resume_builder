<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
</head>

<body>

<h2>My Profile</h2>

<?php
if($result && mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<p>Name: ".$row['fullname']."</p>";
        echo "<p>Email: ".$row['email']."</p>";
        echo "<hr>";
    }
} else {
    echo "No data found";
}
?>

</body>
</html>