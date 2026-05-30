<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    margin:0;
}

.header{
    background:black;
    color:white;
    padding:15px;
    text-align:center;
}

.container{
    text-align:center;
    margin-top:100px;
}

.card{
    background:white;
    padding:20px;
    margin:20px;
    display:inline-block;
    border-radius:10px;
}

button{
    padding:10px 20px;
    background:black;
    color:white;
    border:none;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="header">
<h2>AI Resume Builder Dashboard</h2>
</div>

<div class="container">

<a href="resume_form.php">
<button>Start</button>
</a>

<a href="view_resume.php">
<button>View</button>
</a>

<a href="template1.php">
<button>Template 1</button>
</a>

<a href="template2.php">
<button>Template 2</button>
</a>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

</body>
</html>