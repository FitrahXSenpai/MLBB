<?php

// Pastikan data POST diterima
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan validasi data dari form
    $id = $_POST['id'] ?? null;
    $server = $_POST['server'] ?? null;

    // Validasi Input
    $validationError = validateInput($id, $server);
    if ($validationError) {
        echo json_encode($validationError);
        exit;
    }

    try {
        // Request ke Moogold dan ambil respons
        $response = validasi_moogold($id, $server);

        // Ambil data country list
        $countryList = getCountryList();
        $result = findCountryRegion($response, $countryList);

        // Gabungkan hasil dan kirim response JSON
        echo json_encode([
            "status" => "success",
            "result" => array_merge($result, [
                "id" => $id,
                "server" => $server,
                "nickname" => $response['in-game-nickname'] ?? 'Unknown'
            ])
        ]);
    } catch (Exception $e) {
        // Tangani kesalahan jika terjadi
        http_response_code(500);
        echo json_encode([
            "status" => "failed",
            "message" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "failed",
        "message" => "Metode permintaan tidak valid."
    ]);
}

// === Fungsi untuk Validasi Input ===
function validateInput($id, $server) {
    if (!$id || !$server) {
        return [
            "status" => "failed",
            "message" => "ID Player atau Server ID tidak boleh kosong."
        ];
    }
    return null;
}

// === Fungsi untuk Mendapatkan Data Country List ===
function getCountryList() {
    $filePath = __DIR__ . '/data.json';
    $jsonData = file_get_contents($filePath);
    return json_decode($jsonData, true);
}

// === Fungsi untuk Mencari Negara dan Region ===
function findCountryRegion($response, $countryList) {
    $countryName = 'Unknown';
    $regionName = 'Unknown';

    // Cari negara
    $country = array_filter($countryList, fn($country) => isset($country['countryShortCode']) && $country['countryShortCode'] === $response['country']);
    $country = array_shift($country); // Ambil data negara pertama yang ditemukan

    if ($country) {
        $countryName = $country['countryName'];

        // Cari region jika ada
        if (isset($response['region'])) {
            $region = array_filter($country['regions'] ?? [], fn($region) => strtoupper($region['shortCode']) === strtoupper($response['region']));
            $region = array_shift($region); // Ambil data region pertama yang ditemukan
            if ($region) {
                $regionName = $region['name'];
            }
        }
    }

    return [
        "country" => $countryName,
        "region" => $regionName
    ];
}

// === Fungsi utama validasi Moogold ===
function validasi_moogold($id, $server) {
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
            "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/114 Safari/537.36"
        ]
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception("cURL Error: " . curl_error($ch));
    }
    curl_close($ch);

    $data = json_decode($response, true);
    if (empty($data['message'])) {
        throw new Exception("ID Player atau Server ID tidak valid");
    }

    return parseValidationMessage($data['message']);
}

// === Fungsi untuk Memparse Pesan Validasi ===
function parseValidationMessage($message) {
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

?>
