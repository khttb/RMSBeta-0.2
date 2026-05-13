<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['user_type'] == "admin"){

        $sql = "SELECT * FROM menu_items";

        $result = mysqli_query($conn, $sql);

        if(!$result){
            echo "Error: {$conn->error}";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Menu Items</title>

    <style>

        /* ========== GLOBAL RESET ========== */

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background-color:#f4f4f4;
        }

        /* ========== HEADER ========== */

        .admin-header{
            position: fixed;

            top: 0;
            left: 20%;

            width: 80%;
            height: 80px;

            background-color: #111;

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 40px;

            z-index: 1000;

            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .admin-header-title{
            color:white;
            font-size:26px;
            font-weight:bold;
        }

        /* ========== LOGOUT BUTTON ========== */

        .logout-btn{
            text-decoration:none;

            background-color:crimson;
            color:white;

            padding:12px 20px;

            border-radius:6px;

            transition:0.3s ease;
        }

        .logout-btn:hover{
            background-color:darkred;
        }

        /* ========== SIDEBAR ========== */

        .admin-sidebar{
            position:fixed;

            top:0;
            left:0;

            width:20%;
            height:100vh;

            background-color:#111;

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
            background-color:#333;
            padding-left:40px;
        }

        /* ========== MAIN CONTENT ========== */

        .admin-main{
            margin-left:22%;
            margin-top:100px;

            padding:30px;
        }

        .admin-main h1{
            margin-bottom:25px;
            color:#222;
        }

        /* ========== TABLE ========== */

        table{
            width:100%;
            border-collapse:collapse;
            background:white;

            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        table th{
            background:#222;
            color:white;

            padding:15px;
            text-align:center;
        }

        table td{
            padding:15px;
            border:1px solid #ddd;
            text-align:center;
        }

        table tr:nth-child(even){
            background:#f9f9f9;
        }

        table tr:hover{
            background:#f1f1f1;
        }

        /* ========== IMAGE ========== */

        .item-image{
            width:100px;
            height:80px;

            object-fit:cover;

            border-radius:8px;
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

            table{
                display:block;
                overflow-x:auto;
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
            View Menu Items
        </div>

        <div>
            <a href="../logout.php" class="logout-btn">
                Log Out
            </a>
        </div>

    </div>

    <!-- ========== MAIN CONTENT ========== -->

    <div class="admin-main">

        <h1>Restaurant Menu Items</h1>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Item Name</th>
                    <th>Price</th>
                    <th>Category</th>

                </tr>

            </thead>

            <tbody>

                <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td>
                        <?php echo $row['id']; ?>
                    </td>

                    <td>

                        <img
                        class="item-image"
                        src="../image/<?php echo $row['image']; ?>">

                    </td>

                    <td>
                        <?php echo $row['name']; ?>
                    </td>

                    <td>
                        $<?php echo $row['price']; ?>
                    </td>

                    <td>
                        <?php echo $row['category']; ?>
                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</body>
</html>