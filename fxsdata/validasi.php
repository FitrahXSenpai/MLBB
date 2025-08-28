<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response("failed", "Metode permintaan tidak valid.");
}

$id = isset($_POST['id']) ? sanitize_input($_POST['id']) : null;
$server = isset($_POST['server']) ? sanitize_input($_POST['server']) : null;

if (!$id || !$server) {
    json_response("failed", "ID Player atau Server ID tidak boleh kosong.");
}

try {
    $response = validasi_moogold($id, $server);
    $countryList = load_country_list();
    $countryName = find_country_by_code($response['country'], $countryList);

    json_response("success", [
        "nickname" => $response['in-game-nickname'] ?? 'Unknown',
        "country" => $countryName
    ]);
} catch (Exception $e) {
    http_response_code(500);
    json_response("failed", $e->getMessage());
}

?>
