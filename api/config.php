<?php
// ===== ADMIN SETTINGS =====
define('ADMIN_PASSWORD', 'admin2024');

// ===== DATA FILE =====
define('DATA_FILE', __DIR__ . '/data/customers.json');

// ===== CORS HEADERS =====
function setCorsHeaders() {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// ===== READ DATA =====
function readData() {
    if (!file_exists(DATA_FILE)) {
        file_put_contents(DATA_FILE, json_encode([]));
    }
    $content = file_get_contents(DATA_FILE);
    return json_decode($content, true) ?: [];
}

// ===== WRITE DATA =====
function writeData($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

// ===== GET POST JSON =====
function getPostData() {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?: [];
}

// ===== GENERATE ID =====
function generateId() {
    return uniqid() . '_' . bin2hex(random_bytes(4));
}
?>
