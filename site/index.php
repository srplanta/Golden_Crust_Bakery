<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Crust Bakery</title>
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

    <section class="bakery-intro">
        <div class="hero">
            <div class="hero-text">
                <span class="tag-line">Freshly baked in Rawalpindi</span>
                <h1>Golden Crust Bakery</h1>
                <p>Warm bread, fresh cakes and sweet treats, delivered to your door.</p>
                <p>We bake every morning with simple ingredients and a lot of care. Choose your favourites from our
                    menu, book your order online, and we will deliver it fresh to your home in Rawalpindi.</p>
                <div class="hero-actions">
                    <a href="./menu.php" class="hero-btn">Explore More</a>
                    <a href="./bookings.php" class="hero-btn">Book an Order</a>
                </div>
                <p class="hero-footer">Same-day delivery - Baked fresh daily</p>
            </div>
            <div class="hero-image">
                <img src="./resources/hero.jpg" alt="Freshly baked bread and cakes from Golden Crust Bakery">
            </div>
        </div>
    </section>

    <section class="delivery-hours">
        <h2><u>Delivery hours</u></h2>
        <div class="wrapper">
            <div><b>Mon-Sat:</b> 9:00 AM - 8:00 PM</div>
            <div><b>Sunday:</b> 11:00 AM - 6:00 PM</div>
        </div>
    </section>

    <section class="featured-items">
        <div class="featured-items-container">
            <h1>Our Featured Products</h1>
            <p>Baked fresh every morning and loved across Rawalpindi.</p>
            <div class="grid">
                <div class="card">
                    <img src="./resources/cake.jpg" alt="Chocolate fudge cake with creamy frosting"
                        class="product-image">
                    <div class="card-body">
                        <h2>Best seller</h2>
                        <h3>Chocolate Fudge Cake</h3>
                        <p>Rich chocolate sponge with creamy fudge frosting. Serves 8.</p>
                    </div>
                    <!-- <hr> -->
                    <div class="card-footer">
                        <span class="price">Rs. 2,200</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/bread.jpg" alt="Box of fresh bread, rolls and buns" class="product-image">
                    <div class="card-body">
                        <h2>Family pick</h2>
                        <h3>Family Bread Box</h3>
                        <p>2 milk breads, 6 dinner rolls and 4 buns, baked this morning.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 850</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/cream roll.jpg" alt="Cream rolls filled with vanilla cream"
                        class="product-image">
                    <div class="card-body">
                        <h2>Tea-time treat</h2>
                        <h3>Cream Rolls (6 pcs)</h3>
                        <p>Flaky pastry rolls filled with sweet vanilla cream.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 450</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="booking-order"></section> -->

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