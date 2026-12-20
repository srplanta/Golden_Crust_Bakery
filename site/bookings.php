<?php

session_start();
date_default_timezone_set("Asia/Karachi");
include "db.php";

$name = "";
$phone = "";
$address = "";
$product = "";
$quantity = "";
$delivery_date = "";
$note = "";
$errors = array();

// helper function
function keep_text(string $text)
{
    return htmlspecialchars($text, ENT_QUOTES, "utf-8");
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $product = trim($_POST["product"] ?? "");
    $quantity = trim($_POST["quantity"] ?? "");
    $delivery_date = trim($_POST["delivery_date"] ?? "");
    $note = trim($_POST["note"] ?? "");
    // --------------------------------------

    // check errors
    // check errors in name field
    if ($name == "") {
        $errors["name"] = "Please enter your name.";
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $errors["name"] = "Name must be between 2 and 100 characters.";
    }

    // check errors in phone number field
    $phone = str_replace(array(" ", "-"), "", $phone);

    if ($phone == "") {
        $errors["phone"] = "Please enter your phone number.";
    } elseif (!preg_match("/^(03[0-9]{9}|051[0-9]{7})$/", $phone)) {
        $errors["phone"] = "Enter a mobile like 03001234567 or a landline like 051-1234567.";
    }

    // check errors in address field
    if ($address == "") {
        $errors["address"] = "Please enter your address";
    } elseif (strlen($address) < 10 || strlen($address) > 200) {
        $errors["address"] = "Address must be between 10 and 200 characters.";
    }

    // check errors in quantity field
    if ($quantity == "") {
        $errors["quantity"] = "Please enter a quantity";
    } elseif (!ctype_digit($quantity) || $quantity < 1 || $quantity > 20) {
        $errors["quantity"] = "Quantity must be a whole number from 1 to 20.";
    }

    // check errors in product field
    if ($product == "") {
        $errors["product"] = "Please choose a product from the list";
    }

    // check errors in note field
    if (strlen($note) > 200) {
        $errors["note"] = "Note must be 200 characters or less.";
    }

    // check errors in delivery_date field
    if ($delivery_date == "") {
        $errors["delivery_date"] = "Please choose a delivery date.";
    } else {
        $parts = explode("-", $delivery_date);   // splits 2026-12-21 into year, month, day

        if (count($parts) != 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
            $errors["delivery_date"] = "Delivery date is not a valid date.";
        } elseif ($delivery_date < date("Y-m-d")) {
            $errors["delivery_date"] = "Delivery date cannot be in the past.";
        } elseif ($delivery_date > date("Y-m-d", strtotime("+7 days"))) {
            $errors["delivery_date"] = "We take bookings up to 7 days ahead.";
        }
    }

    // --------------------------------------------------------
    // =================== save to database code ==============
    // --------------------------------------------------------
    if (count($errors) == 0) {
        $sql = "insert into tbl_bookings
            (customer_name, phone, delivery_address, product, quantity, delivery_date, note)
            values
            (:name, :phone, :address, :product, :quantity, :delivery_date, :note)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ":name"  => $name,
            ":phone"    => $phone,
            ":address"  => $address,
            ":product"  => $product,
            ":quantity" => (int)$quantity,
            ":delivery_date"    => $delivery_date,
            ":note" => ($note == "" ? null : $note)
        ));

        // echo "Saved! Order number: " . $pdo->lastInsertId();
        $_SESSION["order_id"] = $pdo->lastInsertId();
        header("Location: confirmation.php");
        exit;
    }
}
?>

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
        <!-- <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {?>
        <p>Name: [<?php echo $name; ?>]</p>
        <p>Phone: [<?php echo $phone; ?>]</p>
        <p>Address: [<?php echo $address; ?>]</p>
        <p>Product: [<?php echo $product; ?>]</p>
        <p>Quantity: [<?php echo $quantity; ?>]</p>
        <p>Delivery Date: [<?php echo $delivery_date; ?>]</p>
        <p>Note: [<?php echo $note; ?>]</p>
        <?php  }?> -->
        <form action="./bookings.php" method="post" class="booking-form">
            <div class="form-group">
                <label for="name" class="control-label">Full Name</label>
                <div class="control-group">
                    <input type="text" id="name" name="name"
                        value="<?php echo keep_text($name) ?>"
                        class="form-control" placeholder="Full Name">
                    <?php if (isset($errors["name"])) { ?>
                    <span class="error">
                        <?php echo $errors["name"]; ?>
                    </span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="phone" class="control-label">Phone Number</label>
                <div class="control-group">
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="03001234567"
                        value="<?php echo keep_text($phone); ?>">
                    <?php if (isset($errors["phone"])) { ?>
                    <span
                        class="error"><?php echo $errors["phone"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="address" class="control-label">Delivery Address</label>
                <div class="control-group">
                    <input type="text" id="address" name="address" class="form-control" placeholder="Delivery Address"
                        value="<?php echo keep_text($address); ?>">
                    <?php if (isset($errors["address"])) { ?>
                    <span
                        class="error"><?php echo $errors["address"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="product" class="control-label">Product</label>
                <div class="control-group">
                    <select id="product" name="product" class="form-control select">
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
                    <?php if (isset($errors["product"])) { ?>
                    <span
                        class="error"><?php echo $errors["product"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="quantity" class="control-label">Quantity</label>
                <div class="control-group">
                    <input type="number" id="quantity" name="quantity" class="form-control"
                        placeholder="Select Quantity"
                        value="<?php echo keep_text($quantity); ?>">
                    <?php if (isset($errors["quantity"])) { ?>
                    <span
                        class="error"><?php echo $errors["quantity"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="delivery_date" class="control-label">Delivery Date</label>
                <div class="control-group">
                    <input type="date" id="delivery_date" name="delivery_date" class="form-control"
                        value="<?php echo keep_text($delivery_date); ?>">
                    <?php if (isset($errors["delivery_date"])) { ?>
                    <span
                        class="error"><?php echo $errors["delivery_date"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group">
                <label for="note" class="control-label">Note (Optional)</label>
                <div class="control-group">
                    <textarea name="note" id="note" class="form-control"
                        placeholder="Write your special instructions if any . ."><?php echo keep_text($note); ?></textarea>
                    <?php if (isset($errors["note"])) { ?>
                    <span
                        class="error"><?php echo $errors["note"]; ?></span>
                    <?php } ?>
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