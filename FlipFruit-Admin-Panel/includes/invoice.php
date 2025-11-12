<?php
// invoice.php - printable invoice page
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: ../index.php"); exit; }

include 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "Invalid order id"; exit; }

$order = wc_get("orders/{$id}");
if (isset($order['error'])) { echo "API Error: " . htmlspecialchars($order['error']); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice #<?=$id?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .invoice { background:#fff; padding:20px; max-width:800px; margin:20px auto; border:1px solid #ddd; }
    .invoice h2{margin-top:0;}
    @media print { .no-print{display:none} }
  </style>
</head>
<body>
<div class="invoice">
  <div style="display:flex;align-items:center;gap:20px;">
    <img src="../assets/img/logo.png" alt="Flipfruit" style="height:60px;">
    <div>
      <h2>Flipfruit Private Admin</h2>
      <div>Avixer Group — Flipfruit Division</div>
    </div>
    <div style="margin-left:auto; text-align:right;">
      <div>Invoice #: <strong><?=$id?></strong></div>
      <div>Date: <?=htmlspecialchars(substr($order['date_created'],0,10))?></div>
    </div>
  </div>

  <hr>

  <div style="display:flex;gap:20px;">
    <div style="flex:1;">
      <h4>Billing</h4>
      <div><?=htmlspecialchars($order['billing']['first_name'].' '.$order['billing']['last_name'])?></div>
      <div><?=htmlspecialchars($order['billing']['address_1'].' '.$order['billing']['city'].' '.$order['billing']['postcode'])?></div>
      <div><?=htmlspecialchars($order['billing']['email'])?></div>
    </div>
    <div style="flex:1;">
      <h4>Shipping</h4>
      <div><?=htmlspecialchars($order['shipping']['first_name'].' '.$order['shipping']['last_name'])?></div>
      <div><?=htmlspecialchars($order['shipping']['address_1'].' '.$order['shipping']['city'].' '.$order['shipping']['postcode'])?></div>
      <div><?=htmlspecialchars($order['shipping']['phone'] ?? '')?></div>
    </div>
  </div>

  <h3>Items</h3>
  <table width="100%" border="1" cellpadding="6" cellspacing="0">
    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach($order['line_items'] as $it): ?>
        <tr>
          <td><?=htmlspecialchars($it['name'])?></td>
          <td><?=htmlspecialchars($it['quantity'])?></td>
          <td>₹<?=htmlspecialchars($it['price'])?></td>
          <td>₹<?=htmlspecialchars(number_format($it['quantity'] * $it['price'],2))?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3 style="text-align:right">Total: ₹<?=htmlspecialchars($order['total'])?></h3>

  <div class="no-print" style="text-align:center;margin-top:15px;">
    <button onclick="window.print()">🖨️ Print / Save as PDF</button>
  </div>
</div>
</body>
</html>