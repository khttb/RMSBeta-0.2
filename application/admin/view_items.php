<?php
session_start();
include "../db.php";
// session_destroy();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type'] == "admin"){
        $sql = "select * from menu_items";
        $result = mysqli_query($conn,$sql);
        if(!$result){
            echo "Error: {$conn->error}";
        } else {
            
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
            overflow-x: hidden;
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
        margin-left: 22%;
        margin-top: 80px;
        }
        .main tr:nth-child(even){
            background-color: lightgray;
        }
        .main table{
            border-collapse: collapse;
            width: 100%;

        }
        .main tr, th, td{
            border: 1px solid black;
            padding: 5px;
        }
        .main form{
            background-color: beige;
            padding: 30px;
            margin-right: 20px;
            text-align: center;
        }
        .main input{
        margin-left: 22%;
        margin-top: 80px;
        padding: 20px;
        border: 2px solid blue;
        display: block;
        }      
        table th{
            margin-right: 10px;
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
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Item Name</th>
                    <th>Item Price</th>
                    <th>Item Category</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
        <td><?php echo $row['id'];?></td>
        <td><img style="width: 100px" src="../image/<?php echo $row['image'];?>"></td>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['price'];?></td>
        <td><?php echo $row['category'];?></td>
        </tr>
<?php } ?>
                
            </tbody>
        </table>
    </div>
</body>
</html>