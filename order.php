<?php
include 'db.php';
header('Content-Type: application/json');

/** Errors that are safe to show to the customer. Anything else is logged and hidden. */
class OrderError extends Exception {}

function fail(int $code, string $msg): void {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Invalid request.');

$data = json_decode(file_get_contents('php://input'), true);
$name = is_array($data) ? trim((string)($data['customer_name'] ?? '')) : '';

if (!is_array($data) || empty($data['items']) || !is_array($data['items']) || $name === '') {
    fail(400, 'Incomplete order details.');
}
if (count($data['items']) > 50) fail(400, 'Too many items in one order.');

// Dine-in needs a table number, pickup needs a phone number.
$type  = ($data['order_type'] ?? '') === 'pickup' ? 'pickup' : 'dine_in';
$table = mb_substr(trim((string)($data['table_no'] ?? '')), 0, 10);
$phone = mb_substr(trim((string)($data['phone'] ?? '')), 0, 20);
if ($type === 'dine_in') {
    if ($table === '') fail(400, 'Please enter your table number.');
    $phone = '';
} else {
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) fail(400, 'Please enter a valid phone number.');
    $table = '';
}

try {
    // Prices, options and availability always come from the DB, never from the browser.
    $prodMap = [];
    $res = $conn->query(
        "SELECT p.id, p.name, p.price, p.options, p.available, c.has_addons
         FROM products p JOIN categories c ON c.id = p.category_id"
    );
    while ($r = $res->fetch_assoc()) $prodMap[(int)$r['id']] = $r;

    $addonMap = [];
    $res = $conn->query("SELECT id, name, price FROM addons");
    while ($r = $res->fetch_assoc()) $addonMap[(int)$r['id']] = $r;

    $lines = [];
    $total = 0.0;

    foreach ($data['items'] as $it) {
        if (!is_array($it)) throw new OrderError('Invalid item in your order.');

        $pid = (int)($it['product_id'] ?? 0);
        $qty = min(20, max(1, (int)($it['quantity'] ?? 1)));

        if (!isset($prodMap[$pid])) throw new OrderError('An item in your order is not on the menu.');
        $p = $prodMap[$pid];
        if (!(int)$p['available']) throw new OrderError($p['name'] . ' is sold out right now.');

        // Flavor / option must be one of the choices defined for that product.
        $option = '';
        if (!empty($p['options'])) {
            $choices = explode(',', $p['options']);
            $option  = trim((string)($it['option'] ?? ''));
            if (!in_array($option, $choices, true)) $option = $choices[0];
        }

        // Add-ons only for categories that allow them.
        $unit = (float)$p['price'];
        $addonNames = [];
        if ((int)$p['has_addons'] && is_array($it['addon_ids'] ?? null)) {
            foreach (array_unique(array_map('intval', $it['addon_ids'])) as $aid) {
                if (isset($addonMap[$aid])) {
                    $unit += (float)$addonMap[$aid]['price'];
                    $addonNames[] = $addonMap[$aid]['name'];
                }
            }
        }

        $total += $unit * $qty;
        $lines[] = [$pid, $qty, $unit, implode(', ', $addonNames), $option];
    }

    $total = round($total, 2);
    $cust  = mb_substr($name, 0, 100);

    $conn->begin_transaction();

    $token = bin2hex(random_bytes(8)); // secret for the customer's tracking link
    $stmt = $conn->prepare(
        "INSERT INTO orders (customer_name, total, order_type, table_no, phone, track_token)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sdssss", $cust, $total, $type, $table, $phone, $token);
    $stmt->execute();
    $order_id = $conn->insert_id;

    $stmt = $conn->prepare(
        "INSERT INTO order_items (order_id, product_id, quantity, unit_price, addons, option_choice)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    foreach ($lines as [$pid, $qty, $unit, $addonStr, $opt]) {
        $stmt->bind_param("iiidss", $order_id, $pid, $qty, $unit, $addonStr, $opt);
        $stmt->execute();
    }

    $conn->commit();
    echo json_encode(['ok' => true, 'order_id' => $order_id, 'total' => $total, 'token' => $token]);

} catch (OrderError $e) {
    fail(400, $e->getMessage());
} catch (Throwable $e) {
    try { $conn->rollback(); } catch (Throwable $ignored) {}
    error_log('order.php: ' . $e->getMessage());
    fail(500, 'Something went wrong. Please try again.');
}
