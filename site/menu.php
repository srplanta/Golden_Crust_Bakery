<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery-Menu</title>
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
            <h1>Our Menu</h1>
            <p>Everything is baked fresh each morning. Prices are in Pakistani rupees.</p>
            <div class="categories">
                <a href="#cakes" class="pill">Cakes</a>
                <a href="#bread" class="pill">Bread</a>
                <a href="#pastries" class="pill">Pastries</a>
            </div>
        </div>
    </section>

    <section class="featured-items">
        <section class="featured-items-container">
            <h2 id="cakes">Cakes</h2>
            <div class="grid">
                <div class="card">
                    <img src="./resources/Chocolate Fudge Cake.jpg" alt="Chocolate Fudge Cake" class="product-image">
                    <div class="card-body">
                        <h2>Best seller</h2>
                        <h3>Chocolate Fudge Cake</h3>
                        <p>Rich chocolate sponge with creamy fudge frosting. Serves 8.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 2,200</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Vanilla Birthday Cake.jpg" alt="Vanilla Birthday Cake" class="product-image">
                    <div class="card-body">
                        <h2>Party favourite</h2>
                        <h3>Vanilla Birthday Cake</h3>
                        <p>Soft vanilla sponge with buttercream and sprinkles. Serves 8.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 1,800</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Red Velvet Cake.jpg" alt="Red Velvet Cake" class="product-image">
                    <div class="card-body">
                        <h2>Premium</h2>
                        <h3>Red Velvet Cake</h3>
                        <p>Velvety red sponge layered with cream cheese frosting. Serves 8.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 2,500</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <section class="featured-items">
        <section class="featured-items-container">
            <h2 id="bread">Bread</h2>
            <div class="grid">
                <div class="card">
                    <img src="./resources/Milk Bread.jpg" alt="Milk Bread" class="product-image">
                    <div class="card-body">
                        <h2>Daily essential</h2>
                        <h3>Milk Bread</h3>
                        <p>Soft, fluffy sandwich loaf. 1 loaf.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 220</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Dinner Rolls (6 pcs).jpg" alt="Dinner Rolls (6 pcs)" class="product-image">
                    <div class="card-body">
                        <h2>Warm and buttery</h2>
                        <h3>Dinner Rolls (6 pcs)</h3>
                        <p>Warm, buttery rolls for the table.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 300</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Family Bread Box.jpg" alt="Family Bread Box" class="product-image">
                    <div class="card-body">
                        <h2>Family pick </h2>
                        <h3>Family Bread Box</h3>
                        <p>2 milk breads, 6 dinner rolls and 4 buns.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 850</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <section class="featured-items">
        <section class="featured-items-container">
            <h2 id="pastries">Pastries</h2>
            <div class="grid">
                <div class="card">
                    <img src="./resources/Cream Rolls (6 pcs).jpg" alt="Cream Rolls (6 pcs)" class="product-image">
                    <div class="card-body">
                        <h2>Tea-time treat</h2>
                        <h3>Cream Rolls (6 pcs)</h3>
                        <p>Flaky pastry rolls filled with vanilla cream.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 450</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Chicken Patties (4 pcs).jpg" alt="Chicken Patties (4 pcs)"
                        class="product-image">
                    <div class="card-body">
                        <h2>Savoury</h2>
                        <h3>Chicken Patties (4 pcs)</h3>
                        <p>Crisp pastry with a spiced chicken filling.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 600</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
                <div class="card">
                    <img src="./resources/Chocolate Eclair (2 pcs).jpg" alt="Chocolate Eclair (2 pcs)"
                        class="product-image">
                    <div class="card-body">
                        <h2>Chocolate lover</h2>
                        <h3>Chocolate Eclair (2 pcs)</h3>
                        <p>Choux pastry filled with cream and topped with chocolate.</p>
                    </div>
                    <div class="card-footer">
                        <span class="price">Rs. 500</span>
                        <a href="./bookings.php" class="card-link">Order Now</a>
                    </div>
                </div>
            </div>
        </section>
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