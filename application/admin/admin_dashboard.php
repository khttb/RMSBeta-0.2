<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['user_type'] != "admin"){
        header("Location: ../login.php");
        exit();
    }

} else {
    header("Location: ../login.php");
    exit();
}

/* ========== GET ADMIN INFO ========== */

$admin_id = $_SESSION['user_id'];

$user_sql = "SELECT * FROM users
WHERE id = '$admin_id'";

$user_result = mysqli_query($conn, $user_sql);

$user_data = mysqli_fetch_assoc($user_result);

$admin_name = $user_data['name'];
$admin_email = $user_data['email'];
$admin_phone = $user_data['phone'];
$admin_address = $user_data['address'];

/* ========== TOTAL MENU ITEMS ========== */

$menu_sql = "SELECT COUNT(*) AS total_menu
FROM menu_items";

$menu_result = mysqli_query($conn, $menu_sql);

$menu_data = mysqli_fetch_assoc($menu_result);

$total_menu = $menu_data['total_menu'];

/* ========== TOTAL RESERVATIONS ========== */

$reservation_sql = "SELECT COUNT(*) AS total_reservations
FROM reservations";

$reservation_result = mysqli_query($conn, $reservation_sql);

$reservation_data = mysqli_fetch_assoc($reservation_result);

$total_reservations =
$reservation_data['total_reservations'];

/* ========== TODAY RESERVATIONS ========== */

$today_sql = "SELECT COUNT(*) AS today_reservations
FROM reservations
WHERE reservation_date = CURDATE()";

$today_result = mysqli_query($conn, $today_sql);

$today_data = mysqli_fetch_assoc($today_result);

$today_reservations =
$today_data['today_reservations'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Anubis Admin Dashboard</title>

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

        /* ========== WELCOME SECTION ========== */

        .welcome-box{

            background:white;

            padding:35px;

            border-radius:15px;

            box-shadow:0 0 10px rgba(0,0,0,0.1);

            margin-bottom:35px;
        }

        .welcome-box h1{

            font-size:36px;

            color:#111;

            margin-bottom:10px;
        }

        .welcome-box p{

            color:#666;

            font-size:17px;
        }

        /* ========== PROFILE CARD ========== */

        .profile-card{

            background:#111;

            color:white;

            padding:30px;

            border-radius:15px;

            margin-bottom:35px;

            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .profile-card h2{

            margin-bottom:25px;

            font-size:28px;
        }

        .profile-info{

            display:grid;

            grid-template-columns:
            repeat(auto-fit, minmax(250px,1fr));

            gap:20px;
        }

        .info-box{

            background:#222;

            padding:20px;

            border-radius:10px;
        }

        .info-box h3{

            font-size:15px;

            margin-bottom:10px;

            color:#bbb;
        }

        .info-box p{

            font-size:17px;

            word-break:break-word;
        }

        /* ========== STATS SECTION ========== */

        .stats-container{

            display:grid;

            grid-template-columns:
            repeat(auto-fit, minmax(250px,1fr));

            gap:25px;

            margin-bottom:40px;
        }

        .card{

            background:white;

            padding:30px;

            border-radius:15px;

            box-shadow:0 0 10px rgba(0,0,0,0.1);

            transition:0.3s ease;
        }

        .card:hover{

            transform:translateY(-5px);

            box-shadow:0 5px 20px rgba(0,0,0,0.15);
        }

        .card h2{

            font-size:18px;

            color:#666;

            margin-bottom:15px;
        }

        .card p{

            font-size:42px;

            font-weight:bold;

            color:#111;
        }

        /* ========== QUICK ACTIONS ========== */

        .quick-actions{

            background:white;

            padding:30px;

            border-radius:15px;

            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        .quick-actions h2{

            margin-bottom:25px;

            color:#222;
        }

        .action-buttons{

            display:flex;

            gap:20px;

            flex-wrap:wrap;
        }

        .action-btn{

            text-decoration:none;

            background:#111;

            color:white;

            padding:16px 24px;

            border-radius:8px;

            transition:0.3s ease;
        }

        .action-btn:hover{

            background:#333;

            transform:translateY(-2px);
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

            .stats-container{
                grid-template-columns:1fr;
            }

            .profile-info{
                grid-template-columns:1fr;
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
            Welcome Back,
            <?php echo $admin_name; ?>
        </div>

        <div>
            <a href="../logout.php"
            class="logout-btn">

                Log Out

            </a>
        </div>

    </div>

    <!-- ========== MAIN CONTENT ========== -->

    <div class="admin-main">

        <!-- WELCOME -->

        <div class="welcome-box">

            <h1>
                Restaurant Control Center
            </h1>

            <p>
                Manage menu items, reservations,
                and restaurant operations from one dashboard.
            </p>

        </div>

        <!-- PROFILE CARD -->

        <div class="profile-card">

            <h2>Administrator Profile</h2>

            <div class="profile-info">

                <!-- NAME -->

                <div class="info-box">

                    <h3>Full Name</h3>

                    <p>
                        <?php echo $admin_name; ?>
                    </p>

                </div>

                <!-- EMAIL -->

                <div class="info-box">

                    <h3>Email Address</h3>

                    <p>
                        <?php echo $admin_email; ?>
                    </p>

                </div>

                <!-- PHONE -->

                <div class="info-box">

                    <h3>Phone Number</h3>

                    <p>
                        <?php echo $admin_phone; ?>
                    </p>

                </div>

                <!-- ADDRESS -->

                <div class="info-box">

                    <h3>Address</h3>

                    <p>
                        <?php echo $admin_address; ?>
                    </p>

                </div>

            </div>

        </div>

        <!-- STATS -->

        <div class="stats-container">

            <!-- MENU ITEMS -->

            <div class="card">

                <h2>Total Menu Items</h2>

                <p>
                    <?php echo $total_menu; ?>
                </p>

            </div>

            <!-- RESERVATIONS -->

            <div class="card">

                <h2>Total Reservations</h2>

                <p>
                    <?php echo $total_reservations; ?>
                </p>

            </div>

            <!-- TODAY -->

            <div class="card">

                <h2>Today's Reservations</h2>

                <p>
                    <?php echo $today_reservations; ?>
                </p>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="quick-actions">

            <h2>Quick Actions</h2>

            <div class="action-buttons">

                <a href="add_items.php"
                class="action-btn">

                    Add New Menu Item

                </a>

                <a href="view_items.php"
                class="action-btn">

                    View Menu Items

                </a>

                <a href="view_reservations.php"
                class="action-btn">

                    Manage Reservations

                </a>

            </div>

        </div>

    </div>

</body>
</html>