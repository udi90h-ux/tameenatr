<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$password = $_GET['password'] ?? '';

if ($password !== ADMIN_PASSWORD) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$data = readData();

// Sort by newest first
$data = array_reverse($data);

echo json_encode(['success' => true, 'customers' => $data, 'count' => count($data)]);
?>
