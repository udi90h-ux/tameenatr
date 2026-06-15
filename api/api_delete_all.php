<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$input = getPostData();
$password = $input['password'] ?? '';

if ($password !== ADMIN_PASSWORD) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// حذف جميع العملاء
writeData([]);

echo json_encode(['success' => true]);
?>
