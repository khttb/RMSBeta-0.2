<?php
session_start();
include "../db.php";
// session_destroy();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        if(isset($_POST['submit'])){
            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $tar_location = "../image/";
            $name = $_POST['name'];
            $price = $_POST['price'];
            $category = $_POST['category'];

            $sql = "insert into menu_items(image,name,price,category)values('$image','$name','$price','$category')";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error: {$conn->error}";
            } else {
                move_uploaded_file($temp_location, $tar_location.$image);
                echo "<h1 style='color: green; position: fixed; top: 15%; left: 45%;'> Operation Successful. <h1>";
            }
        }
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
        .main form{
            margin-left: 30px;
            margin-top: 30px;
            text-align: center;
            
        }
        .main input{
            padding: 20px;
            border: 2px solid blue;
            display: block;
            margin-left: 550px;
            margin-top: 20px;
        }
        .submitbtn{
            background-color: lightgreen;
            color: white;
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
        <form method="post" action="add_items.php" enctype="multipart/form-data">
            Upload Product Image: <input type="file" name="image">
            Enter Product Name: <input type="name" name="name">
            Price: <input type="number" name="price">
            Category: <input type="text" name="category">
            <input class="submitbtn" type="submit" name="submit" value="save">
        </form>
    </div>
</body>
</html>