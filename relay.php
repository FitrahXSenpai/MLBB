<?php
$id = $_POST['id'] ?? '';
$server = $_POST['server'] ?? '';

// Validasi input dulu
if (!$id || !$server) {
    echo json_encode(['status' => 'failed', 'message' => 'ID atau server kosong']);
    exit;
}

$postData = http_build_query([
    "attribute_amount" => "Weekly Pass",
    "text-5f6f144f8ffee" => $id,
    "text-1601115253775" => $server,
    "quantity" => 1,
    "add-to-cart" => 15145,
    "product_id" => 15145,
    "variation_id" => 4690783
]);

$ch = curl_init("https://moogold.com/wp-content/plugins/id-validation-new/id-validation-ajax.php");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/x-www-form-urlencoded",
        "Referer: https://moogold.com/product/mobile-legends/",
        "Origin: https://moogold.com",
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/114 Safari/537.36",
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(['status' => 'failed', 'message' => 'cURL Error: ' . curl_error($ch)]);
    exit;
}
curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode(['status' => 'failed', 'message' => 'HTTP Code: ' . $httpCode]);
    exit;
}

echo $response;
