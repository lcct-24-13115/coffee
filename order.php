<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['items']) || trim($data['customer_name'] ?? '') === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Incomplete order details.']);
    exit;
}

$prodMap = [];
foreach ($conn->query("SELECT id, price FROM products") as $r) $prodMap[$r['id']] = $r['price'];
$addonMap = [];
foreach ($conn->query("SELECT id, name, price FROM addons") as $r) $addonMap[$r['id']] = $r;

$conn->begin_transaction();
try {
    $lines = [];
    $total = 0;

    foreach ($data['items'] as $it) {
        $pid = (int)$it['product_id'];
        $qty = max(1, (int)$it['quantity']);
        if (!isset($prodMap[$pid])) throw new Exception('An item in your order is not on the menu.');

        $unit = (float)$prodMap[$pid];
        $addonNames = [];
        foreach (($it['addon_ids'] ?? []) as $aid) {
            if (isset($addonMap[$aid])) {
                $unit += (float)$addonMap[$aid]['price'];
                $addonNames[] = $addonMap[$aid]['name'];
            }
        }
        $total += $unit * $qty;
        $lines[] = [$pid, $qty, $unit, implode(', ', $addonNames), substr(trim($it['option'] ?? ''), 0, 100)];
    }

    $name = substr(trim($data['customer_name']), 0, 100);
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, total) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $total);
    $stmt->execute();
    $order_id = $conn->insert_id;

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price, addons, option_choice) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($lines as [$pid, $qty, $unit, $addonStr, $opt]) {
        $stmt->bind_param("iiidss", $order_id, $pid, $qty, $unit, $addonStr, $opt);
        $stmt->execute();
    }

    $conn->commit();
    echo json_encode(['ok' => true, 'order_id' => $order_id, 'total' => $total]);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}