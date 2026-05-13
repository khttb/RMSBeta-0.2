<?php
include "db.php";

$message = "";
$message_type = "";

if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
    WHERE email = '$email'";

    $result = mysqli_query($conn, $sql);

    if(!$result){

        $message = "Database Error: {$conn->error}";
        $message_type = "error";

    } else {

        if($result->num_rows > 0){

            $row = mysqli_fetch_assoc($result);

            if($row['password'] == $password){

                session_start();

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = $row['type'];

                if($_SESSION['user_id']){

                    if($_SESSION['user_type'] == "admin"){

                        header("Location: admin/admin_dashboard.php");
                        exit();

                    } else if($_SESSION['user_type'] == "user"){

                        header("Location: index.html");
                        exit();
                    }

                } else {

                    header("Location: login.php");
                    exit();
                }

            } else {

                $message = "Incorrect Password!";
                $message_type = "error";
            }

        } else {

            $message = "No account found with this email.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Anubis Table | Login</title>

    <!-- FONT AWESOME -->

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        /* ========== GLOBAL RESET ========== */

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            font-family:Arial, Helvetica, sans-serif;

            height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            background:
            linear-gradient(
            135deg,
            #111,
            #222,
            #333
            );

            overflow:hidden;
        }

        /* ========== BACKGROUND GLOW ========== */

        .background-circle{

            position:absolute;

            border-radius:50%;

            background:rgba(255,255,255,0.05);

            filter:blur(10px);
        }

        .circle1{
            width:300px;
            height:300px;
            top:-80px;
            left:-80px;
        }

        .circle2{
            width:250px;
            height:250px;
            bottom:-70px;
            right:-70px;
        }

        /* ========== LOGIN CONTAINER ========== */

        .login-container{

            position:relative;

            width:420px;

            background:rgba(255,255,255,0.08);

            backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.1);

            border-radius:20px;

            padding:45px;

            box-shadow:0 10px 30px rgba(0,0,0,0.4);

            color:white;

            z-index:10;
        }

        /* ========== LOGO/TITLE ========== */

        .login-header{

            text-align:center;

            margin-bottom:35px;
        }

        .login-header h1{

            font-size:34px;

            margin-bottom:10px;

            letter-spacing:1px;
        }

        .login-header p{

            color:#ccc;

            font-size:15px;
        }

        /* ========== ALERT MESSAGE ========== */

        .message{

            padding:14px;

            margin-bottom:20px;

            border-radius:8px;

            font-size:14px;

            text-align:center;
        }

        .error{
            background:#842029;
            color:#f8d7da;
        }

        /* ========== FORM GROUP ========== */

        .form-group{
            margin-bottom:25px;
        }

        .form-group label{

            display:block;

            margin-bottom:10px;

            font-size:15px;

            color:#ddd;
        }

        /* ========== INPUT CONTAINER ========== */

        .input-box{

            position:relative;
        }

        .input-box i{

            position:absolute;

            top:50%;
            left:15px;

            transform:translateY(-50%);

            color:#999;
        }

        .input-box input{

            width:100%;

            padding:15px 15px 15px 45px;

            border:none;

            border-radius:10px;

            background:rgba(255,255,255,0.1);

            color:white;

            font-size:15px;

            outline:none;

            transition:0.3s ease;
        }

        .input-box input:focus{

            background:rgba(255,255,255,0.15);

            border:1px solid #888;
        }

        .input-box input::placeholder{
            color:#bbb;
        }

        /* ========== LOGIN BUTTON ========== */

        .login-btn{

            width:100%;

            padding:15px;

            border:none;

            border-radius:10px;

            background:white;

            color:#111;

            font-size:16px;

            font-weight:bold;

            cursor:pointer;

            transition:0.3s ease;
        }

        .login-btn:hover{

            background:#ddd;

            transform:translateY(-2px);
        }

        /* ========== FOOTER LINKS ========== */

        .login-footer{

            margin-top:25px;

            text-align:center;

            color:#ccc;
        }

        .login-footer a{

            color:white;

            text-decoration:none;

            font-weight:bold;

            transition:0.3s ease;
        }

        .login-footer a:hover{

            color:#bbb;
        }

        /* ========== RESPONSIVE ========== */

        @media(max-width:500px){

            .login-container{

                width:90%;

                padding:35px 25px;
            }

            .login-header h1{
                font-size:28px;
            }
        }
        /* ========== RETURN LINK (MATCHES DESIGN) ========== */

.return-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;

    gap:8px;

    margin-top:18px;

    width:100%;

    padding:12px;

    border-radius:10px;

    text-decoration:none;

    font-size:14px;
    font-weight:600;

    color:#fff;

    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);

    transition:0.3s ease;

    backdrop-filter:blur(10px);
}

.return-link i{
    font-size:13px;
    opacity:0.8;
}

.return-link:hover{
    background:rgba(255,255,255,0.15);
    transform:translateY(-2px);
    border-color:rgba(255,255,255,0.3);
}

    </style>

</head>

<body>

    <!-- BACKGROUND DECORATION -->

    <div class="background-circle circle1"></div>
    <div class="background-circle circle2"></div>

    <!-- LOGIN CONTAINER -->

    <div class="login-container">

        <!-- HEADER -->
        
        <div class="login-header">

            <h1>Anubis Table</h1>

            <p>
                Welcome back.
                Sign in to continue.
            </p>

        </div>

        <!-- ERROR MESSAGE -->

        <?php
        if($message != ""){
            echo "<div class='message $message_type'>
            $message
            </div>";
        }
        ?>

        <!-- LOGIN FORM -->

        <form method="post"
        action="login.php">

            <!-- EMAIL -->

            <div class="form-group">

                <label>Email Address</label>

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required>

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <label>Password</label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required>

                </div>

            </div>

            <!-- LOGIN BUTTON -->

            <button
            class="login-btn"
            type="submit"
            name="submit">

                Log In

            </button>

            <a href="./index.html" class="return-link">
    <i class="fa-solid fa-arrow-left"></i>
    Return to Home
</a>
        </form>

    </div>

</body>
</html>