<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            margin:0;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            background:#4da6ff;
            font-family:Arial,sans-serif;
        }

        .box{
            text-align:center;
        }

        h1{
            color:white;
            margin-bottom:20px;
        }

        .logout{
            display:inline-block;
            padding:10px 25px;
            background:red;
            color:white;
            text-decoration:none;
            border-radius:5px;
            font-size:18px;
        }

        .logout:hover{
            background:darkred;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Welcome <?php echo $_SESSION['user']; ?></h1>
    <a class="logout" href="logout.php">Logout</a>
</div>

</body>
</html>