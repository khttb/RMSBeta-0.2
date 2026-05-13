<?php
include "db.php";

$message = "";

if(isset($_POST['submit'])){

    // Bot verification
    if($_POST['cde'] != $_POST['cd']){
        $message = "Incorrect verification code!";
    } else {

        // Collect form data
        $title = $_POST['title'];
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $nation = $_POST['nation'];
        $country = $_POST['country'];
        $phone = $_POST['phone'];

        $table = $_POST['table'];
        $purpose = $_POST['purpose'];
        $meal = $_POST['meal'];

        $time = $_POST['tme'];
        $date = $_POST['dte'];

        // Insert into database
        $sql = "INSERT INTO reservations
        (title, first_name, last_name, email,
        nationality, country, phone,
        table_type, purpose, meal_plan,
        reservation_time, reservation_date)

        VALUES

        ('$title', '$fname', '$lname', '$email',
        '$nation', '$country', '$phone',
        '$table', '$purpose', '$meal',
        '$time', '$date')";

        $result = mysqli_query($conn, $sql);

        if($result){
            $message = "Reservation successful!";
        } else {
            $message = "Database Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Table</title>

    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        body{
            background:#f5f5f5;
        }

        .container{
            margin-top:40px;
        }

        .panel{
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        .btn-primary{
            width:100%;
        }

        .message{
            margin-bottom:20px;
            font-weight:bold;
            color:green;
        }

        .error{
            color:red;
        }
    </style>
</head>

<body>

<div class="container">

    <?php
    if($message != ""){
        echo "<div class='alert alert-info'>$message</div>";
    }
    ?>

    <div class="row">

        <!-- PERSONAL INFORMATION -->
        <div class="col-md-5 col-sm-5">

            <div class="panel panel-primary">

                <div class="panel-heading">
                    PERSONAL INFORMATION
                </div>

                <div class="panel-body">

                    <form action="" method="post">

                        <div class="form-group">
                            <label>Title*</label>

                            <select name="title"
                            class="form-control" required>

                                <option value=""></option>
                                <option value="Miss.">Miss.</option>
                                <option value="Mr.">Mr.</option>
                                <option value="Mrs.">Mrs.</option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>First Name</label>

                            <input type="text"
                            name="fname"
                            class="form-control"
                            required>
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>

                            <input type="text"
                            name="lname"
                            class="form-control"
                            required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>

                            <input type="email"
                            name="email"
                            class="form-control"
                            required>
                        </div>

                        <div class="form-group">

                            <label>Nationality*</label>

                            <label class="radio-inline">
                                <input type="radio"
                                name="nation"
                                value="Egyptian"
                                checked>
                                Egyptian
                            </label>

                            <label class="radio-inline">
                                <input type="radio"
                                name="nation"
                                value="Foreigner">
                                Foreigner
                            </label>
                        </div>

                        <div class="form-group">

                            <label>Country*</label>

                            <select name="country"
                            class="form-control"
                            required>

                                <option value=""></option>
                                <option value="Egypt">Egypt</option>
                                <option value="USA">USA</option>
                                <option value="Germany">Germany</option>
                                <option value="France">France</option>

                            </select>
                        </div>

                        <div class="form-group">

                            <label>Phone Number</label>

                            <input name="phone"
                            type="text"
                            class="form-control"
                            required>
                        </div>

                </div>
            </div>
        </div>

        <!-- RESERVATION INFO -->
        <div class="col-md-6 col-sm-6">

            <div class="panel panel-primary">

                <div class="panel-heading">
                    RESERVATION INFORMATION
                </div>

                <div class="panel-body">

                    <div class="form-group">

                        <label>Type Of Table</label>

                        <select name="table"
                        class="form-control"
                        required>

                            <option value=""></option>
                            <option value="Table for 2">
                                Table for 2
                            </option>

                            <option value="Table for 3">
                                Table for 3
                            </option>

                            <option value="Table for 4">
                                Table for 4
                            </option>

                            <option value="Table for 5">
                                Table for 5
                            </option>

                            <option value="Table for 6">
                                Table for 6
                            </option>
                        </select>
                    </div>

                    <div class="form-group">

                        <label>Purpose</label>

                        <select name="purpose"
                        class="form-control"
                        required>

                            <option value=""></option>
                            <option value="Meeting">
                                Meeting
                            </option>

                            <option value="Casual">
                                Casual
                            </option>

                            <option value="Celebration">
                                Celebration
                            </option>
                        </select>
                    </div>

                    <div class="form-group">

                        <label>Meal Plan</label>

                        <select name="meal"
                        class="form-control"
                        required>

                            <option value=""></option>
                            <option value="Breakfast">
                                Breakfast
                            </option>

                            <option value="Lunch">
                                Lunch
                            </option>

                            <option value="Dinner">
                                Dinner
                            </option>
                        </select>
                    </div>

                    <div class="form-group">

                        <label>Time</label>

                        <input name="tme"
                        type="time"
                        class="form-control"
                        required>
                    </div>

                    <div class="form-group">

                        <label>Date</label>

                        <input name="dte"
                        type="date"
                        class="form-control"
                        required>
                    </div>

                </div>
            </div>
        </div>

        <!-- BOT VERIFICATION -->
        <div class="col-md-12 col-sm-12">

            <div class="well">

                <h4><b>Verify you are not a bot</b></h4>

                <?php
                $Random_code = rand(1000,9999);
                ?>

                <p>
                    Enter the following code:
                    <strong><?php echo $Random_code; ?></strong>
                </p>

                <input type="text"
                name="cde"
                class="form-control"
                required>

                <input type="hidden"
                name="cd"
                value="<?php echo $Random_code; ?>">

                <br>

                <input type="submit"
                name="submit"
                class="btn btn-primary"
                value="Reserve">

                </form>

            </div>
        </div>

    </div>
</div>

</body>
</html>