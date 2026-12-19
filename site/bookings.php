<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Order</title>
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
            <h1>Book an Order</h1>
            <p>Tell us what you would like and we will deliver it fresh.</p>
            <div class="categories">
                <a href="#cakes" class="pill">Cakes</a>
                <a href="#bread" class="pill">Bread</a>
                <a href="#pastries" class="pill">Pastries</a>
            </div>
        </div>
    </section>

    <section class="form-container">
        <form action="./bookings.php" method="post" class="booking-form">
            <div class="form-group">
                <label for="name" class="control-label">Full Name</label>
                <div class="control-group">
                    <input type="text" id="name" name="name" class="form-control" placeholder="Full Name">
                </div>
            </div>

            <div class="form-group">
                <label for="phone" class="control-label">Phone Number</label>
                <div class="control-group">
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="03001234567">
                </div>
            </div>

            <div class="form-group">
                <label for="address" class="control-label">Delivery Address</label>
                <div class="control-group">
                    <input type="text" id="address" name="address" class="form-control" placeholder="Delivery Address">
                </div>
            </div>

            <div class="form-group">
                <label for="product" class="control-label">Product</label>
                <div class="control-group">
                    <select id="product" name="product" class="form-control select" >
                        <option value="">-- Choose a product --</option>
                        <option>Chocolate Fudge Cake</option>
                        <option>Vanilla Birthday Cake</option>
                        <option>Red Velvet Cake</option>
                        <option>Fresh Fruit Cake</option>
                        <option>Milk Bread</option>
                        <option>Dinner Rolls (6 pcs)</option>
                        <option>Family Bread Box</option>
                        <option>Cream Rolls (6 pcs)</option>
                        <option>Chicken Patties (4 pcs)</option>
                        <option>Chocolate Eclair (2 pcs)</option>
                        <option>Butter Cookies (box of 12)</option>
                        <option>Chocolate Chip Cookies (6 pcs)</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="quantity" class="control-label">Quantity</label>
                <div class="control-group">
                    <input type="number" id="quantity" name="quantity" class="form-control" placeholder="Select Quantity">
                </div>
            </div>
            
            <div class="form-group">
                <label for="delivery_date" class="control-label">Delivery Date</label>
                <div class="control-group">
                    <input type="date" id="delivery_date" name="delivery_date" class="form-control">
                </div>
            </div>
            
            <div class="form-group">
                <label for="note" class="control-label">Note (Optional)</label>
                <div class="control-group">
                    <textarea name="note" id="note" class="form-control" placeholder="Write your special instructions if any . ."></textarea>
                </div>
            </div>

            <button type="submit" class="form-control btn">Submit Your Order</button>
        </form>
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