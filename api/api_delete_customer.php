<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$input = getPostData();
$id = $input['id'] ?? '';
$password = $input['password'] ?? '';

if ($password !== ADMIN_PASSWORD) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if (!$id) {
    echo json_encode(['success' => false, 'error' => 'Missing ID']);
    exit;
}

$data = readData();
$newData = array_values(array_filter($data, function($c) use ($id) {
    return $c['id'] !== $id;
}));

writeData($newData);
echo json_encode(['success' => true]);
?>
