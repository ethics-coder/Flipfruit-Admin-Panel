<?php
// pincode.php - separate endpoint if needed (optional)
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: ../index.php"); exit; }
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['pincode'])) {
    $oid = intval($_POST['order_id']);
    $pin = trim($_POST['pincode']);
    $res = wc_put("orders/{$oid}", ['shipping' => ['postcode' => $pin]]);
    header("Location: customer.php?order={$oid}");
    exit;
}
echo "Invalid request.";