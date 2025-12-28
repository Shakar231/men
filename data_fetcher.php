<?php
// data_fetcher.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dataFile = 'data.json';

if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    echo $json;
} else {
    echo json_encode([
        'menuItems' => [],
        'galleryItems' => [],
        'offers' => [],
        'footerInfo' => [],
        'socialMedia' => []
    ]);
}
?>