<?php
// inventory.php - products list and stock update
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: ../index.php"); exit; }

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // handle update stock or delete product
    if (isset($_POST['update_product_id'])) {
        $pid = intval($_POST['update_product_id']);
        $stock = intval($_POST['stock_quantity']);
        $price = trim($_POST['price'] ?? '');
        $payload = [];
        $payload['stock_quantity'] = $stock;
        if ($price !== '') $payload['regular_price'] = (string)$price;
        wc_put("products/{$pid}", $payload);
        header("Location: inventory.php");
        exit;
    } elseif (isset($_POST['delete_product_id'])) {
        $pid = intval($_POST['delete_product_id']);
        // delete product permanently
        $ch = curl_init();
        $url = $api_url . "products/{$pid}?consumer_key={$ck}&consumer_secret={$cs}&force=true";
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);
        header("Location: inventory.php");
        exit;
    }
}

// fetch products
$products = wc_get('products?per_page=50');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Inventory - Flipfruit Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap">
  <h2>Inventory / Products</h2>
  <p><a href="../index.php">← Dashboard</a></p>

  <?php if (isset($products['error'])): ?>
    <div class="error">API Error: <?=htmlspecialchars($products['error'])?></div>
  <?php elseif (empty($products)): ?>
    <div>No products found.</div>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($products as $p): 
        $pid = $p['id'];
        $img = $p['images'][0]['src'] ?? '';
      ?>
        <tr>
          <td><?=htmlspecialchars($pid)?></td>
          <td><?php if($img) echo "<img src='".htmlspecialchars($img)."' style='height:40px'>"; ?></td>
          <td><?=htmlspecialchars($p['name'])?></td>
          <td><?=htmlspecialchars($p['price'])?></td>
          <td><?=htmlspecialchars($p['stock_quantity'] ?? 0)?></td>
          <td>
            <form method="post" style="display:inline-block">
              <input type="hidden" name="update_product_id" value="<?=$pid?>">
              <input type="number" name="stock_quantity" value="<?=intval($p['stock_quantity'] ?? 0)?>" style="width:80px">
              <input type="text" name="price" value="<?=htmlspecialchars($p['price'] ?? '')?>" style="width:80px">
              <button type="submit" class="btn">Update</button>
            </form>

            <form method="post" style="display:inline-block" onsubmit="return confirm('Delete product <?=$pid?>?')">
              <input type="hidden" name="delete_product_id" value="<?=$pid?>">
              <button type="submit" class="btn danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>