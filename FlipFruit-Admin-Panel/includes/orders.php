<?php
// orders.php - list orders and quick actions
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: ../index.php"); exit; }

include 'config.php';

$orders = wc_get('orders?per_page=30');

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Orders - Flipfruit Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap">
  <h2>Recent Orders</h2>
  <p><a href="../index.php">← Dashboard</a></p>

  <?php if (isset($orders['error'])): ?>
    <div class="error">API Error: <?=htmlspecialchars($orders['error'])?></div>
  <?php elseif (empty($orders)): ?>
    <div>No orders found.</div>
  <?php else: ?>
    <table class="table">
      <thead><tr>
        <th>ID</th><th>Customer</th><th>Phone</th><th>Pin</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th>
      </tr></thead>
      <tbody>
      <?php foreach($orders as $o): 
        $id = $o['id'];
        $name = trim(($o['billing']['first_name'] ?? '') . ' ' . ($o['billing']['last_name'] ?? ''));
        $phone = $o['billing']['phone'] ?? '';
        $pin = $o['shipping']['postcode'] ?? ($o['billing']['postcode'] ?? '');
        $total = $o['total'] ?? '';
        $status = $o['status'] ?? '';
        $date = isset($o['date_created']) ? substr($o['date_created'],0,19) : '';
      ?>
        <tr>
          <td><?=htmlspecialchars($id)?></td>
          <td><?=htmlspecialchars($name)?></td>
          <td><?=htmlspecialchars($phone)?></td>
          <td><?=htmlspecialchars($pin)?></td>
          <td>₹<?=htmlspecialchars($total)?></td>
          <td><?=htmlspecialchars($status)?></td>
          <td><?=htmlspecialchars($date)?></td>
          <td>
            <a class="btn" href="customer.php?order=<?=$id?>">View</a>
            <a class="btn" target="_blank" href="invoice.php?id=<?=$id?>">Invoice</a>
            <?php if($status !== 'completed'): ?>
              <form style="display:inline" method="post" onsubmit="return confirm('Mark order <?=$id?> as completed?')">
                <input type="hidden" name="complete_id" value="<?=$id?>">
                <button class="btn" type="submit">Mark Complete</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

</div>

<?php
// Handle mark complete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_id'])) {
    $oid = intval($_POST['complete_id']);
    $r = wc_put("orders/{$oid}", ['status'=>'completed']);
    header("Location: orders.php");
    exit;
}
?>
</body>
</html>