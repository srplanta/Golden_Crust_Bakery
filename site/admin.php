<?php

session_start();

if (!isset($_SESSION["staff_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!-- ************************************************ -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="navbar-container">
            <a href="./index.php" class="logo">Golden Crust Bakery</a>
            <nav class="nav">
                <a href="./index.php" class="nav-link">Home</a>
                <a href="./menu.php" class="nav-link">Menu</a>
                <!-- <a href="#" class="nav-link">Dummy Link</a> -->
            </nav>
        </div>
    </header>

    <section class="page-banner">
        <div class="banner-container">
            <h1>Bookings</h1>
            <p>Welcome,
                <?php echo htmlspecialchars($_SESSION["staff_username"]); ?> : <a
                    href="./logout.php">Logout</a>
            </p>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-column">
                <h3>Golden Crust Bakery</h3>
                <p>Fresh bread, cakes and sweet treats baked every morning in Rawalpindi.</p>
            </div>
            <div class="footer-column">
                <h4>Quick links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="./bookings.php">Book an Order</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Contact</h4>
                <ul>
                    <li>Phone / WhatsApp: 0300-0000000</li>
                    <li>Sample Road, Rawalpindi</li>
                    <li>Mon-Sat: 9:00 AM - 8:00 PM</li>
                    <li>Sun: 11:00 AM - 6:00 PM</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Golden Crust Bakery. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>