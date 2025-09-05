<?php
include '../admin/config.php';

$data = json_decode(file_get_contents('php://input'), true);
if ($data && is_array($data)) {
    foreach ($data as $order) {
        $stmt = $conn->prepare("INSERT INTO orders (items, total, payment_method, timestamp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", json_encode($order['items']), $order['total'], $order['payment_method'], $order['timestamp']);
        $stmt->execute();
        $stmt->close();
    }
    echo json_encode(['status' => 'success', 'message' => 'Orders synced']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No data']);
}
?>