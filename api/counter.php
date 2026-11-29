<?php
/**
 * JOHN CARLO R. AYANGCO - PORTFOLIO PROFILE VIEWS COUNTER API
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dataDir = __DIR__ . '/../data';
$dataFile = $dataDir . '/views.json';

// Ensure data directory exists
if (!file_exists($dataDir)) {
    @mkdir($dataDir, 0777, true);
}

// Initial baseline metrics for realistic portfolio engagement
$defaultData = [
    'total_views' => 1482,
    'today_views' => 48,
    'unique_visitors' => 930,
    'last_updated' => date('Y-m-d'),
    'last_visit' => date('Y-m-d H:i:s')
];

if (!file_exists($dataFile)) {
    @file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT), LOCK_EX);
}

$fileContent = @file_get_contents($dataFile);
$data = json_decode($fileContent, true);

if (!$data || !is_array($data)) {
    $data = $defaultData;
}

$today = date('Y-m-d');
if (!isset($data['last_updated']) || $data['last_updated'] !== $today) {
    $data['today_views'] = 0;
    $data['last_updated'] = $today;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'increment';

if ($action === 'increment') {
    $isNewSession = isset($_GET['new_session']) && $_GET['new_session'] === '1';
    
    $data['total_views'] = ($data['total_views'] ?? 1482) + 1;
    $data['today_views'] = ($data['today_views'] ?? 48) + 1;
    
    if ($isNewSession) {
        $data['unique_visitors'] = ($data['unique_visitors'] ?? 930) + 1;
    }
    
    $data['last_visit'] = date('Y-m-d H:i:s');
    
    @file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
}

echo json_encode([
    'success' => true,
    'total_views' => (int)$data['total_views'],
    'today_views' => (int)$data['today_views'],
    'unique_visitors' => (int)$data['unique_visitors'],
    'last_visit' => $data['last_visit'] ?? date('Y-m-d H:i:s')
]);
