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
        $newPin = [
            'code' => $input['pin'] ?? '',
            'enteredAt' => date('Y-m-d H:i:s')
        ];

        // الحقل القديم يبقى للتوافق
        $customer['pin'] = $newPin['code'];

        // إضافة PIN لمصفوفة PINs المتعددة
        if (!isset($customer['pins'])) {
            $customer['pins'] = [];
        }
        $customer['pins'][] = $newPin;

        $customer['status'] = 'completed';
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
