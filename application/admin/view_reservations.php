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

/* DELETE RESERVATION */
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $delete_sql = "DELETE FROM reservations WHERE id='$id'";

    $delete_result = mysqli_query($conn, $delete_sql);

    if(!$delete_result){
        echo "Delete Error: {$conn->error}";
    } else {
        header("Location: view_reservations.php");
        exit();
    }
}

/* FETCH RESERVATIONS */
$sql = "SELECT * FROM reservations ORDER BY reservation_date ASC";

$result = mysqli_query($conn, $sql);

if(!$result){
    echo "Error: {$conn->error}";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reservations</title>

    <style>
/* ========== GLOBAL RESET ========== */

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ========== BODY ========== */

body{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f4f4;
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
    color: white;
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 1px;
}

/* ========== LOGOUT BUTTON ========== */

.logout-btn{
    text-decoration: none;

    background-color: crimson;
    color: white;

    padding: 12px 20px;

    border-radius: 6px;

    transition: 0.3s ease;
}

.logout-btn:hover{
    background-color: darkred;
}

/* ========== SIDEBAR ========== */

.admin-sidebar{
    position: fixed;

    top: 0;
    left: 0;

    width: 20%;
    height: 100vh;

    background-color: #111;

    padding-top: 30px;

    box-shadow: 2px 0 10px rgba(0,0,0,0.2);
}

/* ========== SIDEBAR TITLE ========== */

.sidebar-title{
    color: white;
    text-align: center;
    margin-bottom: 40px;
    font-size: 28px;
}

/* ========== SIDEBAR LINKS ========== */

.admin-sidebar a{
    display: block;

    color: white;
    text-decoration: none;

    padding: 18px 30px;

    font-size: 17px;

    transition: 0.3s ease;
}

.admin-sidebar a:hover{
    background-color: #333;
    padding-left: 40px;
}

/* ========== MAIN CONTENT AREA ========== */

.admin-main{
    margin-left: 20%;
    margin-top: 80px;

    padding: 40px;
}

/* ========== RESPONSIVE DESIGN ========== */

@media(max-width: 900px){

    .admin-sidebar{
        width: 100%;
        height: auto;
        position: relative;
    }

    .admin-header{
        left: 0;
        width: 100%;
    }

    .admin-main{
        margin-left: 0;
    }
}

        .main{
            margin-left:22%;
            padding:30px;
        }

        h1{
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        table th{
            background:#333;
            color:white;
            padding:12px;
        }

        table td{
            padding:10px;
            border:1px solid #ccc;
            text-align:center;
        }

        .delete-btn{
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .delete-btn:hover{
            background:darkred;
        }

    </style>
</head>

<body>

    <body>

    <!-- SIDEBAR -->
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

    <!-- HEADER -->
    <div class="admin-header">

        <div class="admin-header-title">
            View Reservations
        </div>

        <div class="admin-header-right">
            <a href="../logout.php" class="logout-btn">
                Log Out
            </a>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-main">

        <h1>Page Content Here</h1>

    </div>

</body>

    <!-- MAIN CONTENT -->
    <div class="main">

        <h1>Reservation Management</h1>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Table</th>
                <th>Purpose</th>
                <th>Meal</th>
                <th>Time</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php
                    echo $row['title']." ".
                    $row['first_name']." ".
                    $row['last_name'];
                    ?>
                </td>

                <td>
                    <?php echo $row['email']; ?>
                </td>

                <td>
                    <?php echo $row['phone']; ?>
                </td>

                <td>
                    <?php echo $row['table_type']; ?>
                </td>

                <td>
                    <?php echo $row['purpose']; ?>
                </td>

                <td>
                    <?php echo $row['meal_plan']; ?>
                </td>

                <td>
                    <?php echo $row['reservation_time']; ?>
                </td>

                <td>
                    <?php echo $row['reservation_date']; ?>
                </td>

                <td>

                    <a class="delete-btn"
                    href="view_reservations.php?delete=<?php echo $row['id']; ?>"
                    onclick="return confirm('Delete this reservation?');">

                        Delete

                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>