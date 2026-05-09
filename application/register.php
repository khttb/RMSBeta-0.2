<?php
include "db.php";
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $type = "user";
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $sql = "insert into users(name,email,password,type,address,phone)values('$name','$email','$password','$type','$address','$phone')";
    $result = mysqli_query($conn,$sql);

    if(!$result){
        echo "Error: {$conn->error}";
    } else {
        echo "<h1 style='color: green; position: fixed; top: 15%; left: 45%;'> Account Created Successfuly. <h1>";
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
        .textarea{
            width: 100%;
            height: 70%;
        }
    </style>
</head>
<body>
    <form class="form" method="post" action="register.php">
        Name: <input type="text" name="name" required>
        Email: <input type="email" name="email" required>
        Password: <input type="password" name="password" required>
        Address: <textarea name="address" class="textarea">

        </textarea>
        <br>
        Phone Number: <input type="text" name="phone" required>
        <input class="loginbutton" type="submit" name="submit" value="Sign Up">
        <a href="login.php">Log In</a>
    </form>
</body>
</html>