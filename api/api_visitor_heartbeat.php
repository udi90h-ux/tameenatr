<?php
require_once __DIR__ . '/config.php';
setCorsHeaders();

define('VISITORS_FILE', __DIR__ . '/data/visitors.json');
define('VISITOR_TIMEOUT', 30);

function readVisitors() {
    if (!file_exists(VISITORS_FILE)) {
        file_put_contents(VISITORS_FILE, json_encode([]));
    }
    $content = file_get_contents(VISITORS_FILE);
    return json_decode($content, true) ?: [];
}

function writeVisitors($data) {
    file_put_contents(VISITORS_FILE, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

function getRealIP() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) return $_SERVER['HTTP_CF_CONNECTING_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    if (!empty($_SERVER['HTTP_X_REAL_IP'])) return $_SERVER['HTTP_X_REAL_IP'];
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function getCountryFromIP($ip) {
    if (in_array($ip, ['127.0.0.1', '::1', 'localhost']) || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0 || strpos($ip, '172.') === 0) {
        return ['country' => 'محلي', 'flag' => '🏠', 'code' => 'LOCAL', 'city' => ''];
    }

    $countries = [
        'AE' => ['الإمارات', '🇦🇪'], 'SA' => ['السعودية', '🇸🇦'], 'KW' => ['الكويت', '🇰🇼'],
        'QA' => ['قطر', '🇶🇦'], 'BH' => ['البحرين', '🇧🇭'], 'OM' => ['عُمان', '🇴🇲'],
        'IQ' => ['العراق', '🇮🇶'], 'JO' => ['الأردن', '🇯🇴'], 'EG' => ['مصر', '🇪🇬'],
        'MA' => ['المغرب', '🇲🇦'], 'TN' => ['تونس', '🇹🇳'], 'DZ' => ['الجزائر', '🇩🇿'],
        'LY' => ['ليبيا', '🇱🇾'], 'SD' => ['السودان', '🇸🇩'], 'YE' => ['اليمن', '🇾🇪'],
        'LB' => ['لبنان', '🇱🇧'], 'PS' => ['فلسطين', '🇵🇸'], 'SY' => ['سوريا', '🇸🇾'],
        'US' => ['أمريكا', '🇺🇸'], 'GB' => ['بريطانيا', '🇬🇧'], 'DE' => ['ألمانيا', '🇩🇪'],
        'FR' => ['فرنسا', '🇫🇷'], 'IN' => ['الهند', '🇮🇳'], 'PK' => ['باكستان', '🇵🇰'],
        'TR' => ['تركيا', '🇹🇷'], 'IR' => ['إيران', '🇮🇷'], 'CN' => ['الصين', '🇨🇳'],
        'RU' => ['روسيا', '🇷🇺'], 'PH' => ['الفلبين', '🇵🇭'], 'BD' => ['بنغلاديش', '🇧🇩'],
        'NP' => ['نيبال', '🇳🇵'], 'ID' => ['إندونيسيا', '🇮🇩'], 'ET' => ['إثيوبيا', '🇪🇹'],
        'NL' => ['هولندا', '🇳🇱'], 'IT' => ['إيطاليا', '🇮🇹'], 'ES' => ['إسبانيا', '🇪🇸'],
        'CA' => ['كندا', '🇨🇦'], 'AU' => ['أستراليا', '🇦🇺'], 'JP' => ['اليابان', '🇯🇵'],
        'KR' => ['كوريا', '🇰🇷'], 'SG' => ['سنغافورة', '🇸🇬'], 'MY' => ['ماليزيا', '🇲🇾'],
    ];

    try {
        $ctx = stream_context_create(['http' => ['timeout' => 3]]);
        $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city", false, $ctx);
        if ($response) {
            $data = json_decode($response, true);
            if ($data && $data['status'] === 'success') {
                $code = $data['countryCode'];
                $city = $data['city'] ?? '';
                if (isset($countries[$code])) {
                    return ['country' => $countries[$code][0], 'flag' => $countries[$code][1], 'code' => $code, 'city' => $city];
                }
                return ['country' => $data['country'], 'flag' => '🌍', 'code' => $code, 'city' => $city];
            }
        }
    } catch (Exception $e) {}

    return ['country' => 'غير معروف', 'flag' => '🌍', 'code' => 'XX', 'city' => ''];
}

$post = getPostData();
$action = $post['action'] ?? '';
$visitorId = $post['visitor_id'] ?? '';
$page = $post['page'] ?? '';
$customerId = $post['customer_id'] ?? '';

$visitors = readVisitors();
$now = time();

// تنظيف الزوار المنتهية صلاحيتهم
$visitors = array_values(array_filter($visitors, function($v) use ($now) {
    return ($now - $v['last_seen']) < VISITOR_TIMEOUT;
}));

if ($action === 'heartbeat' && $visitorId) {
    $ip = getRealIP();
    $found = false;

    foreach ($visitors as &$v) {
        if ($v['visitor_id'] === $visitorId) {
            $v['last_seen'] = $now;
            $v['page'] = $page;
            if ($customerId) $v['customer_id'] = $customerId;
            $found = true;
            break;
        }
    }
    unset($v);

    $isNew = false;
    if (!$found) {
        $geo = getCountryFromIP($ip);
        $visitors[] = [
            'visitor_id' => $visitorId,
            'ip' => $ip,
            'country' => $geo['country'],
            'flag' => $geo['flag'],
            'code' => $geo['code'],
            'city' => $geo['city'],
            'page' => $page,
            'customer_id' => $customerId,
            'joined_at' => $now,
            'last_seen' => $now
        ];
        $isNew = true;
    }

    writeVisitors($visitors);
    echo json_encode(['success' => true, 'is_new' => $isNew, 'count' => count($visitors)]);

} elseif ($action === 'leave' && $visitorId) {
    $visitors = array_values(array_filter($visitors, function($v) use ($visitorId) {
        return $v['visitor_id'] !== $visitorId;
    }));
    writeVisitors($visitors);
    echo json_encode(['success' => true, 'count' => count($visitors)]);

} elseif ($action === 'get_visitors') {
    writeVisitors($visitors);
    echo json_encode(['success' => true, 'visitors' => $visitors, 'count' => count($visitors)]);

} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>
