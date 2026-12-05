<?php
// Customer order tracking. Needs both the order id and its secret key (?id=12&k=abcd...).
include 'db.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function peso($n) { return '₱' . number_format((float)$n, 2); }

$id    = (int)($_GET['id'] ?? 0);
$key   = (string)($_GET['k'] ?? '');
$order = null;

if ($id > 0 && $key !== '') {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && !empty($row['track_token']) && hash_equals($row['track_token'], $key)) $order = $row;
}

$items = [];
if ($order) {
    $stmt = $conn->prepare(
        "SELECT oi.quantity, oi.addons, oi.option_choice, p.name
         FROM order_items oi JOIN products p ON p.id = oi.product_id
         WHERE oi.order_id = ? ORDER BY oi.id"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$steps = ['pending' => 'Order received', 'preparing' => 'Being prepared', 'ready' => 'Ready!', 'done' => 'Completed'];
$msgs  = [
    'pending'   => "We got your order. We'll start on it shortly.",
    'preparing' => 'Our barista is preparing your order. ☕',
    'ready'     => null, // set below (depends on dine-in / pickup)
    'done'      => 'Enjoy! Thank you for ordering from kapeh.anne.',
    'cancelled' => 'This order was cancelled. Please ask our staff if you have questions.',
];
if ($order) {
    $msgs['ready'] = $order['order_type'] === 'dine_in'
        ? 'Your order is ready and will be brought to your table.'
        : 'Your order is ready for pickup at the counter!';
}
$final = $order && in_array($order['status'], ['done', 'cancelled'], true);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ($order && !$final): ?><meta http-equiv="refresh" content="15"><?php endif; ?>
<title>Track order | kapeh.anne</title>
<style>
  :root{--brown:#4a2511;--mid:#8b6542;--cream:#f5f0e8;--peach:#fbdcc0;--line:#e6ddd0}
  *{box-sizing:border-box}
  body{margin:0;font-family:'Segoe UI',Arial,sans-serif;background:var(--cream);color:#1e1409}
  .wrap{max-width:440px;margin:0 auto;padding:22px 16px}
  .card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px}
  h1{margin:0 0 4px;color:var(--brown);font-size:22px} .sub{color:var(--mid);margin:0 0 18px;font-size:14px}
  .steps{display:flex;justify-content:space-between;margin:18px 0 8px}
  .step{flex:1;text-align:center;font-size:11px;color:#a89885;position:relative}
  .dot{width:26px;height:26px;border-radius:50%;background:#e9e1d5;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:13px}
  .step.done .dot{background:var(--mid)} .step.now .dot{background:var(--brown);box-shadow:0 0 0 4px var(--peach)}
  .step.now{color:var(--brown);font-weight:700}
  .msg{background:var(--peach);color:var(--brown);border-radius:12px;padding:12px 14px;margin:14px 0;font-weight:600}
  .msg.bad{background:#fde0e0;color:#a11}
  ul{padding-left:18px;margin:8px 0} li small{color:#7a6652}
  .row{display:flex;justify-content:space-between;font-size:15px;margin-top:6px}
  .total{border-top:1px solid var(--line);margin-top:12px;padding-top:12px;font-weight:700;font-size:18px;color:var(--brown)}
  a.btn{display:block;text-align:center;margin-top:16px;background:var(--brown);color:#fff;text-decoration:none;padding:12px;border-radius:30px;font-weight:700}
  small.hint{display:block;text-align:center;color:#9a8672;margin-top:10px}
</style></head><body><div class="wrap"><div class="card">
<?php if (!$order): ?>
  <h1>Order not found</h1>
  <p class="sub">The tracking link is invalid or incomplete.</p>
  <a class="btn" href="index.php">Back to menu</a>
<?php else: ?>
  <h1>Order #<?= (int)$order['id'] ?></h1>
  <p class="sub"><?= h($order['customer_name']) ?> ·
    <?= $order['order_type'] === 'dine_in' ? 'Table ' . h($order['table_no']) : 'Pickup' ?></p>

  <?php if ($order['status'] !== 'cancelled'): ?>
    <?php $keys = array_keys($steps); $cur = array_search($order['status'], $keys, true); ?>
    <div class="steps">
      <?php foreach ($keys as $i => $k): ?>
        <div class="step <?= $i < $cur ? 'done' : ($i === $cur ? 'now' : '') ?>">
          <div class="dot"><?= $i < $cur ? '✓' : $i + 1 ?></div><?= h($steps[$k]) ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="msg <?= $order['status'] === 'cancelled' ? 'bad' : '' ?>"><?= h($msgs[$order['status']] ?? '') ?></div>

  <ul>
    <?php foreach ($items as $it): ?>
      <li><?= (int)$it['quantity'] ?>× <?= h($it['name']) ?>
        <?php $extra = trim(($it['option_choice'] ?? '') . ((($it['option_choice'] ?? '') && ($it['addons'] ?? '')) ? ', ' : '') . ($it['addons'] ?? '')); ?>
        <?php if ($extra !== ''): ?><br><small><?= h($extra) ?></small><?php endif; ?></li>
    <?php endforeach; ?>
  </ul>
  <div class="row total"><span>Total</span><span><?= peso($order['total']) ?></span></div>

  <?php if (!$final): ?><small class="hint">This page updates automatically.</small><?php endif; ?>
  <a class="btn" href="index.php">Order again</a>
<?php endif; ?>
</div></div></body></html>
