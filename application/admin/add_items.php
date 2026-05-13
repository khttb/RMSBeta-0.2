<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['user_type'] == "admin"){

        if(isset($_POST['submit'])){

            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];

            $tar_location = "../image/";

            $name = $_POST['name'];
            $price = $_POST['price'];
            $category = $_POST['category'];

            $sql = "INSERT INTO menu_items
            (image, name, price, category)

            VALUES

            ('$image', '$name', '$price', '$category')";

            $result = mysqli_query($conn, $sql);

            if(!$result){

                $message = "Error: {$conn->error}";

            } else {

                move_uploaded_file(
                    $temp_location,
                    $tar_location.$image
                );

                $message = "Menu item added successfully!";
            }
        }

    } else {

        header("Location: ../login.php");
        exit();
    }

} else {

    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Add Menu Items</title>

    <style>

        /* ========== GLOBAL RESET ========== */

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f4f4f4;
        }

        /* ========== HEADER ========== */

        .admin-header{

            position:fixed;

            top:0;
            left:20%;

            width:80%;
            height:80px;

            background:#111;

            display:flex;
            justify-content:space-between;
            align-items:center;

            padding:0 40px;

            z-index:1000;

            box-shadow:0 2px 10px rgba(0,0,0,0.2);
        }

        .admin-header-title{
            color:white;
            font-size:26px;
            font-weight:bold;
        }

        /* ========== LOGOUT BUTTON ========== */

        .logout-btn{

            text-decoration:none;

            background:crimson;
            color:white;

            padding:12px 20px;

            border-radius:6px;

            transition:0.3s ease;
        }

        .logout-btn:hover{
            background:darkred;
        }

        /* ========== SIDEBAR ========== */

        .admin-sidebar{

            position:fixed;

            top:0;
            left:0;

            width:20%;
            height:100vh;

            background:#111;

            padding-top:30px;

            box-shadow:2px 0 10px rgba(0,0,0,0.2);
        }

        .sidebar-title{

            color:white;

            text-align:center;

            margin-bottom:40px;

            font-size:28px;
        }

        .admin-sidebar a{

            display:block;

            color:white;
            text-decoration:none;

            padding:18px 30px;

            font-size:17px;

            transition:0.3s ease;
        }

        .admin-sidebar a:hover{

            background:#333;

            padding-left:40px;
        }

        /* ========== MAIN CONTENT ========== */

        .admin-main{

            margin-left:22%;
            margin-top:100px;

            padding:40px;
        }

        .admin-main h1{

            margin-bottom:30px;

            color:#222;
        }

        /* ========== FORM CONTAINER ========== */

        .form-container{

            background:white;

            width:500px;

            padding:40px;

            border-radius:12px;

            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        /* ========== FORM GROUP ========== */

        .form-group{
            margin-bottom:25px;
        }

        .form-group label{

            display:block;

            margin-bottom:10px;

            font-weight:bold;

            color:#333;
        }

        .form-group input{

            width:100%;

            padding:14px;

            border:1px solid #ccc;

            border-radius:6px;

            font-size:15px;
        }

        .form-group input:focus{

            outline:none;

            border-color:#111;
        }

        /* ========== SUBMIT BUTTON ========== */

        .submit-btn{

            width:100%;

            padding:15px;

            border:none;

            border-radius:6px;

            background:green;

            color:white;

            font-size:16px;

            cursor:pointer;

            transition:0.3s ease;
        }

        .submit-btn:hover{
            background:darkgreen;
        }

        /* ========== SUCCESS MESSAGE ========== */

        .message{

            margin-bottom:20px;

            padding:15px;

            border-radius:6px;

            background:#d4edda;

            color:#155724;

            font-weight:bold;
        }

        /* ========== RESPONSIVE ========== */

        @media(max-width:900px){

            .admin-sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .admin-header{
                left:0;
                width:100%;
            }

            .admin-main{
                margin-left:0;
            }

            .form-container{
                width:100%;
            }
        }

    </style>

</head>

<body>

    <!-- ========== SIDEBAR ========== -->

    <div class="admin-sidebar">

        <h2 class="sidebar-title">
            Dashboard
        </h2>

        <a href="admin_dashboard.php">
            Admin Dashboard
        </a>

        <a href="add_items.php">
            Add Menu Items
        </a>

        <a href="view_items.php">
            View Menu Items
        </a>

        <a href="view_reservations.php">
            View Reservations
        </a>

    </div>

    <!-- ========== HEADER ========== -->

    <div class="admin-header">

        <div class="admin-header-title">
            Add Menu Items
        </div>

        <div>
            <a href="../logout.php" class="logout-btn">
                Log Out
            </a>
        </div>

    </div>

    <!-- ========== MAIN CONTENT ========== -->

    <div class="admin-main">

        <h1>Add New Menu Item</h1>

        <?php
        if(isset($message)){
            echo "<div class='message'>$message</div>";
        }
        ?>

        <div class="form-container">

            <form method="post"
            action="add_items.php"
            enctype="multipart/form-data">

                <!-- IMAGE -->

                <div class="form-group">

                    <label>Upload Product Image</label>

                    <input type="file"
                    name="image"
                    required>

                </div>

                <!-- NAME -->

                <div class="form-group">

                    <label>Product Name</label>

                    <input type="text"
                    name="name"
                    placeholder="Enter product name"
                    required>

                </div>

                <!-- PRICE -->

                <div class="form-group">

                    <label>Price</label>

                    <input type="number"
                    name="price"
                    placeholder="Enter product price"
                    required>

                </div>

                <!-- CATEGORY -->

                <div class="form-group">

                    <label>Category</label>

                    <input type="text"
                    name="category"
                    placeholder="Enter category"
                    required>

                </div>

                <!-- SUBMIT -->

                <button class="submit-btn"
                type="submit"
                name="submit">

                    Save Item

                </button>

            </form>

        </div>

    </div>

</body>
</html>