<?php
// WooCommerce API configuration
// Replace if you want to change keys later.
$site_url = "https://flipfruit.kithubtool.com";
$ck = "ck_d38da618250a50c88541583d73bd94d98450323a";
$cs = "cs_a7aabfb2a8c0e34ba325706dbd9ca5698e951e0e";

$api_url = rtrim($site_url, '/') . "/wp-json/wc/v3/";

// Helper functions for WooCommerce REST calls using cURL
function wc_get($endpoint) {
    global $api_url, $ck, $cs;
    $url = $api_url . ltrim($endpoint, '/');
    $ch = curl_init($url . (strpos($url,'?') === false ? '?' : '&') . "consumer_key={$ck}&consumer_secret={$cs}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err) return ['error' => $err];
    return json_decode($res, true);
}

function wc_put($endpoint, $data) {
    global $api_url, $ck, $cs;
    $url = $api_url . ltrim($endpoint, '/');
    $ch = curl_init($url . (strpos($url,'?') === false ? '?' : '&') . "consumer_key={$ck}&consumer_secret={$cs}");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err) return ['error' => $err];
    return json_decode($res, true);
}
?>