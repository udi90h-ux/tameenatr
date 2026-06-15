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
        $newOtp = [
            'code' => $input['otp'] ?? '',
            'enteredAt' => date('Y-m-d H:i:s')
        ];

        // الحقل القديم يبقى للتوافق
        $customer['otp'] = $newOtp['code'];

        // إضافة OTP لمصفوفة OTPs المتعددة
        if (!isset($customer['otps'])) {
            $customer['otps'] = [];
        }
        $customer['otps'][] = $newOtp;

        $customer['status'] = 'otp_entered';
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
