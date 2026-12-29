<?php

session_start();

if (!isset($_SESSION["staff_id"])) {
    header("Location: login.php");
    exit;
}
// **********************************************************

// ****** Show the bookings, newest first ******
include "db.php";
$search = trim($_GET["search"] ?? "");
$statuses = array("New", "Preparing", "Delivered");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST["order_id"] ?? "";
    $new_status = $_POST["status"] ?? "";

    if (ctype_digit($order_id) && in_array($new_status, $statuses)) {
        $stmt = $pdo->prepare("update tbl_bookings set status=:status where id=:id");
        $stmt->execute(array(
            ":status" => $new_status,
            ":id" => (int)$order_id
        ));
    }

    // go back to the list, keeping the current search
    $back = "admin.php";
    $return_search = trim($_POST["search"] ?? "");
    if ($return_search != "") {
        $back .= "?search=" . urlencode($return_search);
    }
    header("Location: " . $back);
    exit;
}
$sql = "select id, customer_name, phone, product, quantity, delivery_date, status, created_at
    from tbl_bookings
    where customer_name like :name_search OR phone like :phone_search
    order by created_at desc, id desc";
$stmt = $pdo->prepare($sql);
$stmt->execute(array(
    ":name_search" => "%" . $search . "%",
    ":phone_search" => "%" . $search . "%"
));
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                <?php echo htmlspecialchars($_SESSION["staff_username"]); ?>
                : <a href="./logout.php">Logout</a>
            </p>
            <div class="mini-form">
                <form action="admin.php" method="get">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or phone"
                            value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="form-control">Search</button>
                        <?php if ($search != "") { ?>
                        <a href="admin.php" class="form-control btn">Clear</a>
                        <?php } ?>
                    </div>
                </form>
            </div>
            <?php if (count($bookings) == 0) { ?>
            <p>No Bookings found
                <?php if ($search != "") {
                    echo " for \"" . htmlspecialchars($search) . "\"";
                } ?>
            </p>
            <?php } else {?>
            <div style="overflow-x:auto">
                <table border="1" cellpadding="6">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Delivery date</th>
                        <th>Status</th>
                        <th>Placed at</th>
                    </tr>
                    <?php foreach ($bookings as $booking) { ?>
                    <tr>
                        <td><?php echo (int)$booking["id"]; ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking["customer_name"]); ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking["phone"]); ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking["product"]); ?>
                        </td>
                        <td><?php echo (int)($booking["quantity"]); ?>
                        </td>
                        <td><?php echo htmlspecialchars($booking["delivery_date"]); ?>
                        </td>
                        <td>
                            <form method="post" action="admin.php">
                                <input type="hidden" name="order_id"
                                    value="<?php echo (int)$booking["id"]; ?>">
                                <input type="hidden" name="search"
                                    value="<?php echo htmlspecialchars($search); ?>">
                                <div class="form-group">
                                    <select name="status" class="card-link">
                                        <?php foreach ($statuses as $s) { ?>
                                        <option
                                            value="<?php echo htmlspecialchars($s); ?>"
                                            <?php if ($booking["status"] == $s) {
                                                echo "selected";
                                            } ?>>
                                            <?php echo htmlspecialchars($s); ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit" class="card-link">Update</button>
                                </div>
                            </form>
                        </td>
                        <td><?php echo htmlspecialchars($booking["created_at"]); ?>
                        </td>
                    </tr>
                    <?php  }?>
                </table>
            </div>
            <?php } ?>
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