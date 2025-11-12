<?php
session_start();

/*
 Flipfruit Admin Panel v1.0.2
 Developer: Arun Vishwakarma (ethicscoder)
 Login: Flipadmin / Fahed@2020
*/

// Admin credentials
$ADMIN_USER = "Flipadmin";
$ADMIN_PASS = "Fahed@2020";

// Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Login handling
if (!isset($_SESSION['logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
        if ($_POST['username'] === $ADMIN_USER && $_POST['password'] === $ADMIN_PASS) {
            $_SESSION['logged_in'] = true;
            header("Location: index.php");
            exit;
        } else {
            $login_error = "Invalid username or password.";
        }
    }
    ?>
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Flipfruit Admin Login</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <meta name="viewport" content="width=device-width,initial-scale=1">
    </head>
    <body>
        <div class="login-box">
            <img src="assets/img/logo.png" alt="Flipfruit" style="max-width:140px;margin-bottom:10px;">
            <h2>Flipfruit Admin Login</h2>
            <?php if(isset($login_error)) echo "<p class='error'>{$login_error}</p>"; ?>
            <form method="post">
                <input name="username" placeholder="Username" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <button type="submit">Login</button>
            </form>
            <p class="small">Developed by Arun Vishwakarma (ethicscoder)</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Logged-in area
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Flipfruit Admin Panel</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
<header>
  <div class="header-inner">
    <div class="brand">
      <img src="assets/img/logo.png" alt="Flipfruit" />
      <div class="brand-text">
        <h1>Flipfruit Admin Panel</h1>
        <small>Managed by Arun Vishwakarma</small>
      </div>
    </div>
    <div class="header-actions">
      <a href="index.php">Dashboard</a> |
      <a href="includes/orders.php">Orders</a> |
      <a href="includes/inventory.php">Inventory</a> |
      <a href="includes/invoice.php">Invoices</a> |
      <a href="?action=logout">Logout</a>
    </div>
  </div>
</header>

<main class="container">
  <section class="card">
    <h2>Welcome, Flipadmin</h2>
    <p>Use the left menu links to manage orders, inventory, invoices and customer details.</p>
    <div class="quick">
      <a class="btn" href="includes/orders.php">Open Orders</a>
      <a class="btn" href="includes/inventory.php">Open Inventory</a>
      <a class="btn" href="includes/invoice.php">Open Invoices</a>
    </div>
  </section>

  <section class="card">
    <h3>Notes</h3>
    <ul>
      <li>Ensure config in <code>includes/config.php</code> has correct WooCommerce keys.</li>
      <li>For Hostinger: upload folder to <code>public_html/adminpanel/</code>.</li>
    </ul>
  </section>
</main>

<footer class="footer">
  <p>Avixor Group — Flipfruit Division · Developed by Arun Vishwakarma (ethicscoder)</p>
</footer>
</body>
</html>