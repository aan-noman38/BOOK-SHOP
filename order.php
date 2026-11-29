<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: POST');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Only POST requests are accepted.']);
    exit;
}
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['customer']['name']) || empty($data['customer']['mobile']) ||
    empty($data['customer']['email']) || empty($data['customer']['address']) || empty($data['items'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Please fill all fields and add a book.']);
    exit;
}
$ordersFile = __DIR__ . '/orders.json';
$orders = file_exists($ordersFile) ? json_decode(file_get_contents($ordersFile), true) : [];
if (!is_array($orders)) $orders = [];
$orderId = 'DBS-' . date('ymd') . '-' . str_pad((string)(count($orders)+1), 4, '0', STR_PAD_LEFT);
$data['orderId'] = $orderId;
$data['createdAt'] = date('c');
$orders[] = $data;
if (file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['message' => 'Unable to save order. Check folder permission.']);
    exit;
}
echo json_encode(['success' => true, 'orderId' => $orderId]);
?>
