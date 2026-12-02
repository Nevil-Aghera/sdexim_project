<?php
// Prevent caching across browsers, proxies, and CDNs
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/include/config.php';

$response = [
    'success' => false,
    'data' => []
];

if ($conn && !$conn->connect_error) {
    // Query ordered the same way as Admin "Products List" (Products_Id DESC)
    $sql = "SELECT SQL_NO_CACHE `Products_Id`, `Products_Name`, `Products_Code` FROM `products` ORDER BY `Products_Id` DESC";
    $result = $conn->query($sql);
    
    if ($result) {
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = [
                'id' => intval($row['Products_Id']),
                'name' => $row['Products_Name'],
                'code' => $row['Products_Code']
            ];
        }
        $response['success'] = true;
        $response['data'] = $products;
    }
}

echo json_encode($response);
exit;
