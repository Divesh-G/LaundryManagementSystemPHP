<?php
include 'includes/connect.php';

header('Content-Type: application/json');

$service_id = $_GET['service_id'] ?? 0;

if (!$service_id) {
    echo json_encode(['Top Wear' => 0, 'Bottom Wear' => 0, 'Woolen' => 0, 'Others' => 0]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT item_type, price FROM pricing WHERE service_id = ?");
    $stmt->execute([$service_id]);
    $pricing = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $result = [
        'Top Wear' => $pricing['Top Wear'] ?? 0,
        'Bottom Wear' => $pricing['Bottom Wear'] ?? 0,
        'Woolen' => $pricing['Woolen'] ?? 0,
        'Others' => $pricing['Others'] ?? 0
    ];
    
    echo json_encode($result);
} catch (PDOException $e) {
    echo json_encode(['Top Wear' => 0, 'Bottom Wear' => 0, 'Woolen' => 0, 'Others' => 0]);
}
?>