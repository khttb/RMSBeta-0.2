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
        <link rel="stylesheet" href="./styles/booktable.css">
        <link href="assets/css/bootstrap.css" rel="stylesheet" />
        <link href="assets/css/font-awesome.css" rel="stylesheet" />
        <link href="assets/css/custom-styles.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
        <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- SEO: Primary Meta Tags -->
        <title>Anubis Table</title>
        <meta name="description" content="FoodieHub offers a delicious menu of freshly prepared meals. Browse our popular food items, book a table online, and enjoy a healthy dining experience.">
        <meta name="keywords" content="restaurant, food menu, book a table, healthy food, delicious meals, online booking, FoodieHub">
        <meta name="author" content="Alpha Team">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="https://www.foodiehub.com/">

        <!-- SEO: Open Graph (for social sharing) -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="FoodieHub | Enjoy Delicious Food & Book a Table Online">
        <meta property="og:description" content="Browse our menu of freshly prepared meals and book a table at FoodieHub. Healthy food, great taste.">
        <meta property="og:image" content="https://www.foodiehub.com/images/og-cover.jpg">
        <meta property="og:url" content="https://www.foodiehub.com/">
        <meta property="og:site_name" content="FoodieHub">

        <!-- SEO: Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="FoodieHub | Delicious Food & Online Booking">
        <meta name="twitter:description" content="Browse our menu of freshly prepared meals and book a table at FoodieHub.">
        <meta name="twitter:image" content="https://www.foodiehub.com/images/og-cover.jpg">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- SEO: Structured Data (JSON-LD) -->
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Restaurant",
          "name": "FoodieHub",
          "description": "A restaurant offering delicious, freshly prepared meals with online table booking.",
          "url": "https://www.foodiehub.com",
          "telephone": "+20-XXX-XXXXXXX",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Smart Village",
            "addressLocality": "Cairo",
            "addressCountry": "EG"
          },
          "servesCuisine": "International",
          "priceRange": "$$",
          "hasMenu": "https://www.foodiehub.com/menu.html",
          "sameAs": [
            "https://www.facebook.com/foodiehub",
            "https://www.instagram.com/foodiehub"
          ]
        }
        </script>
    </head>
    <body>

<!-- ========== HEADER ========== -->
<header>
    <div class="header">

        <!-- Mobile side menu -->
        <div class="headerbar" role="navigation" aria-label="Mobile navigation">
            <div class="account">
                <ul>
                    <a href="index.html" aria-label="Home">
                        <li><i class="fa-solid fa-house-chimney" aria-hidden="true"></i></li>
                    </a>
                    <a href="account.html" aria-label="My account">
                        <li><i class="fa-solid fa-user" id="user-mb" aria-hidden="true"></i></li>
                    </a>
                </ul>
            </div>
            <nav class="nav" aria-label="Main navigation">
                <ul>
                    <a href="index.html"><li>Home</li></a>
                    <a href="#main_slide2"><li>About</li></a>
                    <a href="menu.php"><li>Food Menu</li></a>
                    <a href="booking.html"><li>Order</li></a>
                </ul>
            </nav>
        </div>

        <!-- Logo -->
        <div class="logo">
            <a href="index.html">
                <img src="./content/rstntlogo.png" alt="Anubis Table" width="100" height="75">
            </a>
        </div>

        <!-- Hamburger icon (mobile) -->
        <div class="bar" role="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="headerbar">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
            <i class="fa-solid fa-xmark" id="hdcross" aria-hidden="true"></i>
        </div>

        <!-- Desktop navigation -->
        <nav class="nav" aria-label="Main navigation">
            <ul>
                <a href="index.html"><li>Home</li></a>
                <a href="./index.html#main_slide2"><li>About</li></a>
                <a href="menu.php"><li>Food Menu</li></a>
                <a href="booktable.php"><li>Reservations</li></a>
            </ul>
        </nav>

        <!-- Desktop account icons -->
        <div class="account">
            <ul>
                <a href="index.html" aria-label="Home">
                    <li><i class="fa-solid fa-house-chimney" aria-hidden="true"></i></li>
                </a>
                <!-- <a href="#" aria-label="Search">
                    <li><i class="fa-solid fa-magnifying-glass serchicon2" id="searchicon2" aria-hidden="true"></i></li>
                </a>
                <div class="search" id="searchinput2" role="search" aria-label="Site search">
                    <input type="search" placeholder="Search food..." aria-label="Search food items">
                    <i class="fa-solid fa-magnifying-glass serchicon" aria-hidden="true"></i>
                </div> -->
                <a href="login.php" aria-label="My account">
                    <li><i class="fa-solid fa-user" id="user-lap" aria-hidden="true"></i></li>
                </a>
            </ul>
        </div>

    </div>
</header>

<!-- ========== MAIN CONTENT ========== -->
<div id="menubox">
    <div id="innermenubox">
        <div id="reservationsBox">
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
        </div>
</div>
</div>
</main>

<!-- ========== FOOTER ========== -->
<footer class="footer" aria-label="Site footer">
    <div class="footer-1">
        <div class="logo">
            <a href="index.html">
                <img src="./content/rstntlogo.png" alt="Anubis Table" width="200" height="100">
            </a>
        </div>
        <div>
            <address>
                <p>Email: <a href="mailto:alpha21@hotmail.com" style="color:inherit">alpha21@hotmail.com</a></p>
                <p>Smart Village, Cairo, Egypt</p>
            </address>
        </div>
    </div>
    <nav class="footer-2" aria-label="Footer navigation">
        <ul style="list-style:none;padding:0">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="menu.php">Food Menu</a></li>
            <li><a href="booktable.php">Make a Reservation</a></li>
        </ul>
        <p>&copy; 2026 FoodieHub. Powered by Alpha Team.</p>
    </nav>
</footer>

    <script src="app.js"></script>
    </body>
</html>