<?php require_once 'http://localhost/ml/fxsdata/validasi.php' ?>
<?php

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function json_response($status, $message) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => $status,
        is_array($message) ? "result" : "message" => $message
    ]);
    exit;
}

function validasi_moogold($id, $server) {
    $postData = [
        "attribute_amount" => "Weekly Pass",
        "text-5f6f144f8ffee" => $id,
        "text-1601115253775" => $server,
        "quantity" => 1,
        "add-to-cart" => 15145,
        "product_id" => 15145,
        "variation_id" => 4690783
    ];

    $ch = curl_init("https://moogold.com/wp-content/plugins/id-validation-new/id-validation-ajax.php");

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($postData),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/x-www-form-urlencoded",
            "Referer: https://moogold.com/product/mobile-legends/",
            "Origin: https://moogold.com",
            "User-Agent: Mozilla/5.0"
        ],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        throw new Exception("cURL Error: " . curl_error($ch));
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (empty($data['message'])) {
        throw new Exception("ID Player atau Server ID tidak valid.");
    }

    return parse_moogold_response($data['message']);
}

function parse_moogold_response($message) {
    $lines = explode("\n", $message);
    $result = [];

    foreach ($lines as $line) {
        if (strpos($line, ':') !== false) {
            [$key, $value] = explode(":", $line, 2);
            $key = strtolower(trim(str_replace(" ", "-", $key)));
            $result[$key] = trim($value);
        }
    }

    return $result;
}

function load_country_list() {
    $file = __DIR__ . 'http://localhost/ml/datalist/data.json';

    if (!file_exists($file)) {
        throw new Exception("File data negara tidak ditemukan.");
    }

    $json = file_get_contents($file);
    $data = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Gagal memuat data negara.");
    }

    return $data;
}

function find_country_by_code($code, $countryList) {
    foreach ($countryList as $country) {
        if ($country['countryShortCode'] === $code) {
            return $country['countryName'] ?? 'Unknown';
        }
    }
    return 'Unknown';
}

?>
