<?php
// admin_api.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dataFile = 'data.json';

function loadData() {
    global $dataFile;
    
    if (file_exists($dataFile)) {
        $json = file_get_contents($dataFile);
        return json_decode($json, true);
    }
    return ['menuItems' => [], 'galleryItems' => [], 'offers' => [], 'footerInfo' => [], 'socialMedia' => []];
}

function saveData($data) {
    global $dataFile;
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    echo json_encode(['success' => true, 'data' => loadData()]);
} elseif (($method === 'POST' || $method === 'PUT') && $input && isset($input['data'])) {
    saveData($input['data']);
    echo json_encode(['success' => true, 'message' => 'Data saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>