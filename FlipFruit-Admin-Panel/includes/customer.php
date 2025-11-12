<?php
// customer.php - show order details and allow pin update
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: ../index.php"); exit; }

include 'config.php';

$order_id = intval($_GET['order'] ?? 0);
if (!$order_id) { echo "Invalid order id"; exit; }

$order = wc_get("orders/{$order_id}");
if (isset($order['error'])) { echo "API Error: " . htmlspecialchars($order['error']); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pincode'])) {
    $newpin = trim($_POST['pincode']);
    // Update shipping postcode
    $update = wc_put("orders/{$order_id}", [
        'shipping' => ['postcode' => $newpin]
    ]);
    header("Location: customer.php?order={$order_id}");
    exit;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order <?=$order_id?> - Flipfruit Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap">
  <a href="orders.php">← Back to Orders</a>
  <h2>Order #<?=htmlspecialchars($order_id)?></h2>

  <h3>Customer</h3>
  <p><b>Name:</b> <?=htmlspecialchars($order['billing']['first_name'] ?? '')?> <?=htmlspecialchars($order['billing']['last_name'] ?? '')?></p>
  <p><b>Email:</b> <?=htmlspecialchars($order['billing']['email'] ?? '')?></p>
  <p><b>Phone:</b> <?=htmlspecialchars($order['billing']['phone'] ?? '')?></p>

  <h3>Billing Address</h3>
  <p><?=htmlspecialchars(($order['billing']['address_1'] ?? '') . ' ' . ($order['billing']['city'] ?? '') . ' ' . ($order['billing']['postcode'] ?? ''))?></p>

  <h3>Shipping Address</h3>
  <p id="shipaddr"><?=htmlspecialchars(($order['shipping']['address_1'] ?? '') . ' ' . ($order['shipping']['city'] ?? '') . ' ' . ($order['shipping']['postcode'] ?? ''))?></p>

  <h4>Edit Pincode</h4>
  <form method="post">
    <input name="pincode" value="<?=htmlspecialchars($order['shipping']['postcode'] ?? $order['billing']['postcode'] ?? '')?>" required>
    <button type="submit">Update Pincode</button>
  </form>

  <h3>Items</h3>
  <table class="table">
    <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
    <tbody>
      <?php foreach($order['line_items'] as $item): ?>
        <tr>
          <td><?=htmlspecialchars($item['name'])?></td>
          <td><?=htmlspecialchars($item['quantity'])?></td>
          <td>₹<?=htmlspecialchars($item['price'])?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p><b>Total:</b> ₹<?=htmlspecialchars($order['total'])?></p>
  <p><b>Payment Method:</b> <?=htmlspecialchars($order['payment_method_title'] ?? '')?></p>

  <a class="btn" href="invoice.php?id=<?=$order_id?>" target="_blank">Print Invoice</a>
</div>
</body>
</html>