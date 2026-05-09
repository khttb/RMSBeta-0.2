<?php
include "db.php";
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "select * from users where email = '$email'";
    $result = mysqli_query($conn,$sql);

    if(!$result){
        echo "Error: {$conn->error}";
    } else {
        if($result->num_rows>0){
            $row = mysqli_fetch_assoc($result);
            if($row['password'] == $password){
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = $row['type'];

                if($_SESSION['user_id']){
                    if($_SESSION['user_type'] == "admin"){
                        header("Location: admin/admin_dashboard.php");
                    } if ($_SESSION['user_type'] == "user") {
                        header("#");
                    }
                } else {
                    header("Location: login.php");
                }
            } else {
                echo "<h1 style='color: red; position: fixed; top: 15%; left: 45%;'> Incorrect Password... <h1>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anubis Table</title>
    <style type="text/css">
        .form{
            position: fixed;
            top: 35%;
            left: 45%;
            padding: 30px;
            background-color: beige;
        }
        .form input{
            display: block;
            padding: 10px;
            margin: 10px;
        }
        .loginbutton {
            background-color: lightgreen;
            color: white;
            width: 100%;
        }
    </style>
</head>
<body>
    <form class="form" method="post" action="login.php">
        Email: <input type="email" name="email" required>
        Password: <input type="password" name="password" required>
        <input class="loginbutton" type="submit" name="submit" value="Log in">
        <a href="register.php">Register</a>
    </form>
</body>
</html>