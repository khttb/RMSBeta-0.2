<?php
session_start();
// session_destroy();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){

    } if ($_SESSION['user_type'] == "user") {
        header("#");
    }
} else {
    header("Location: ../login.php");
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anubis Admin Dashboard</title>
    <style type="text/css">
        *{
            padding: 0px;
            margin: 0px;
        }
        .header{
            padding: 30px;
            background-color: black;
            color: white;
            text-align: right;
        }
        .header a{
            text-decoration: none;
            color: white;
            background-color: red;
            
        }
        .sidebar{
            background-color: black;
            color: white;
            position: fixed;
            top: 0;
            height: 100%;
            width: 20%;
            border: 1px solid blue;
            text-align: center;
        }
        .sidebar a{
            text-decoration: none;
            display: block;
            padding: 30px 10px;
            margin: 0;

        }
        .sidebar a:hover{
            background-color: lightgray;
        }
        .main{
            margin-left: 30px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="../logout.php">Log Out</a>
    </div>
    <div class="sidebar">
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="add_items.php">Add Menu Items</a>
        <a href="view_items.php">View Menu Items</a>
    </div>
    <div class="main">
        <p>
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugiat quidem ipsum dicta minima consectetur quam ex officia veritatis voluptate aut doloribus incidunt, velit quo consequatur eveniet placeat optio, molestiae vero!
        </p>
    </div>
</body>
</html>