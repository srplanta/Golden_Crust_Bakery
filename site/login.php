<?php

session_start();
include "db.php";

$message = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $password == "") {
        $message = "Please enter your username and password.";
    } else {
        // 1. find the staff member by username
        $sql = "select id, username, password_hash from tbl_staff where username=:username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(":username" => $username));
        $staff = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. check the password against the stored hash
        if ($staff && password_verify($password, $staff["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["staff_id"] = $staff["id"];
            $_SESSION["staff_username"] = $staff["username"];

            header("Location: admin.php");
            exit;
        } else {
            $message = "Wrong username or password.";
        }
    }
}

?>
<!-- ********************************************************* -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>staff login</title>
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

    <section class="delivery-hours">
        <h2><u>Delivery hours</u></h2>
        <div class="wrapper">
            <div><b>Mon-Sat:</b> 9:00 AM - 8:00 PM</div>
            <div><b>Sunday:</b> 11:00 AM - 6:00 PM</div>
        </div>
    </section>
    <section class="form-container">
        <h1>Staff Login</h1>
        <?php if ($message != "") { ?>
        <span
            class="error"><?php echo htmlspecialchars($message); ?></span>
        <?php } ?>
        <form action="./login.php" method="post" class="booking-form">
            <div class="form-group">
                <label for="username" class="control-label">User Name</label>
                <div class="control-group">
                    <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($username); ?>"
                        class="form-control" placeholder="Username">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="control-label">Password</label>
                <div class="control-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="password">
                </div>
            </div>


            <button type="submit" class="form-control btn">Log In</button>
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