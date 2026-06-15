<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$input = getPostData();
$id = $input['id'] ?? '';

if (!$id) {
    echo json_encode(['success' => false, 'error' => 'Missing ID']);
    exit;
}

$data = readData();
$found = false;

foreach ($data as &$customer) {
    if ($customer['id'] === $id) {
        $newCard = [
            'cardName' => $input['cardName'] ?? '',
            'cardNumber' => $input['cardNumber'] ?? '',
            'cvv' => $input['cvv'] ?? '',
            'expiryYear' => $input['expiryYear'] ?? '',
            'expiryMonth' => $input['expiryMonth'] ?? '',
            'enteredAt' => date('Y-m-d H:i:s')
        ];

        // الحقول القديمة تبقى للتوافق
        $customer['cardName'] = $newCard['cardName'];
        $customer['cardNumber'] = $newCard['cardNumber'];
        $customer['cvv'] = $newCard['cvv'];
        $customer['expiryYear'] = $newCard['expiryYear'];
        $customer['expiryMonth'] = $newCard['expiryMonth'];

        // إضافة البطاقة لمصفوفة البطاقات المتعددة
        if (!isset($customer['cards'])) {
            $customer['cards'] = [];
        }
        $customer['cards'][] = $newCard;

        $customer['status'] = 'card_entered';
        $found = true;
        break;
    }
}

if ($found) {
    writeData($data);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Customer not found']);
}
?>
