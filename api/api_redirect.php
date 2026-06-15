<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

$input = getPostData();
$action = $input['action'] ?? '';

// ===== SET REDIRECT: الأدمن يحدد وين يروح العميل =====
if ($action === 'set') {
    $id = $input['id'] ?? '';
    $target = $input['target'] ?? ''; // 'otp', 'reject', 'bank_confirm', 'card_payment', 'waiting', 'pin', 'personal_info', 'payment_summary', 'index'
    
    if (!$id || !$target) {
        echo json_encode(['success' => false, 'error' => 'Missing id or target']);
        exit;
    }
    
    // حفظ التوجيه في ملف منفصل
    $redirectFile = __DIR__ . '/data/redirects.json';
    $redirects = [];
    if (file_exists($redirectFile)) {
        $redirects = json_decode(file_get_contents($redirectFile), true) ?: [];
    }
    
    $redirects[$id] = [
        'target' => $target,
        'setAt' => date('Y-m-d H:i:s')
    ];
    
    file_put_contents($redirectFile, json_encode($redirects, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    
    // تحديث حالة العميل في البيانات
    $data = readData();
    foreach ($data as &$customer) {
        if ($customer['id'] === $id) {
            if ($target === 'reject') {
                $customer['status'] = 'card_rejected';
            } elseif ($target === 'otp') {
                $customer['status'] = 'waiting_otp';
            } elseif ($target === 'bank_confirm') {
                $customer['status'] = 'waiting_bank';
            } elseif ($target === 'card_payment') {
                $customer['status'] = 'card_entered';
            } elseif ($target === 'waiting') {
                $customer['status'] = 'card_entered';
            } elseif ($target === 'pin') {
                $customer['status'] = 'otp_entered';
            }
            break;
        }
    }
    writeData($data);
    
    echo json_encode(['success' => true]);
    exit;
}

// ===== CHECK REDIRECT: العميل يسأل وين يروح =====
if ($action === 'check') {
    $id = $input['id'] ?? '';
    
    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'Missing id']);
        exit;
    }
    
    $redirectFile = __DIR__ . '/data/redirects.json';
    $redirects = [];
    if (file_exists($redirectFile)) {
        $redirects = json_decode(file_get_contents($redirectFile), true) ?: [];
    }
    
    if (isset($redirects[$id])) {
        $target = $redirects[$id]['target'];
        // حذف التوجيه بعد القراءة (استخدام مرة واحدة)
        unset($redirects[$id]);
        file_put_contents($redirectFile, json_encode($redirects, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        
        echo json_encode(['success' => true, 'target' => $target]);
    } else {
        echo json_encode(['success' => true, 'target' => 'wait']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
?>
