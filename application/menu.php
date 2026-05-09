<?php
include "db.php";
$sql = "select * from menu_items";
        $result = mysqli_query($conn,$sql);
        if(!$result){
            echo "Error: {$conn->error}";
        } else {
            
        }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="stylesheet" href="./styles/menu.css">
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
                    <a href="#" aria-label="Search">
                        <li><i class="fa-solid fa-magnifying-glass searchicon1" aria-hidden="true"></i></li>
                    </a>
                    <a href="">
                        <li><i class="fa-solid fa-magnifying-glass searchicon" id="searchicon1" aria-hidden="true"></i></li>
                    </a>
                    <!-- <div class="search" id="searchinput1" role="search" aria-label="Site search">
                        <input type="search" placeholder="Search food..." aria-label="Search food items">
                        <i class="fa-solid fa-magnifying-glass srchicon" aria-hidden="true"></i>
                    </div> -->
                    <a href="account.html" aria-label="My account">
                        <li><i class="fa-solid fa-user" id="user-mb" aria-hidden="true"></i></li>
                    </a>
                </ul>
            </div>
            <nav class="nav" aria-label="Main navigation">
                <ul>
                    <a href="index.html"><li>Home</li></a>
                    <a href="#main_slide2"><li>About</li></a>
                    <a href="menu.html"><li>Food Menu</li></a>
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
                <a href="#main_slide2"><li>About</li></a>
                <a href="menu.html"><li>Food Menu</li></a>
                <a href="booking.html"><li>Order</li></a>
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
<main>
<div id="menubox">
    <div id="innermenubox">
    <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Item Name</th>
                    <th>Item Price</th>
                    <th>Item Category</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
        <td><img style="width: 100px" src="./image/<?php echo $row['image'];?>"></td>
        <td><?php echo $row['name'];?></td>
        <td>$<?php echo $row['price'];?></td>
        <td><?php echo $row['category'];?></td>
        </tr>
<?php } ?>
                
            </tbody>
        </table>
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
            <li><a href="menu.html">Food Menu</a></li>
            <li><a href="booking.html">Make an order</a></li>
        </ul>
        <p>&copy; 2026 FoodieHub. Powered by Alpha Team.</p>
    </nav>
</footer>

    <script src="app.js"></script>
    </body>
</html>