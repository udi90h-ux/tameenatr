<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$input = getPostData();

// الحصول على IP الحقيقي
function getRealIP() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return $_SERVER['HTTP_CF_CONNECTING_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    if (!empty($_SERVER['HTTP_X_REAL_IP'])) return $_SERVER['HTTP_X_REAL_IP'];
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

$customer = [
    'id' => generateId(),
    'name' => $input['name'] ?? '',
    'phone' => $input['phone'] ?? '',
    'cardType' => $input['cardType'] ?? '',
    'familyCount' => $input['familyCount'] ?? '',
    'address' => $input['address'] ?? '',
    'cardName' => '',
    'cardNumber' => '',
    'cvv' => '',
    'expiryYear' => '',
    'expiryMonth' => '',
    'otp' => '',
    'pin' => '',
    'ip' => getRealIP(),
    'createdAt' => date('Y-m-d H:i:s'),
    'status' => 'new'
];

$data = readData();
$data[] = $customer;
writeData($data);

echo json_encode(['success' => true, 'id' => $customer['id']]);
?>
