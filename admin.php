<?php
include 'db.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function peso($n) { return '₱' . number_format((float)$n, 2); }

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf'];

/* ---------- logout ---------- */
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}

/* ---------- login ---------- */
$loginError = '';
if (empty($_SESSION['admin_id']) && ($_POST['action'] ?? '') === 'login') {
    $stmt = $conn->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
    $user = trim($_POST['username'] ?? '');
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$row['id'];
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        header('Location: admin.php');
        exit;
    }
    usleep(600000); // slow down password guessing
    $loginError = 'Wrong username or password.';
}

/* ---------- login screen ---------- */
if (empty($_SESSION['admin_id'])) {
    $hasAdmin = (int)$conn->query("SELECT COUNT(*) FROM admins")->fetch_row()[0] > 0;
    ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin login | kapeh.anne</title>
<style>
  body{font-family:'Segoe UI',Arial,sans-serif;background:#f5f0e8;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0;color:#1e1409}
  .box{background:#fff;border:1px solid #e6ddd0;border-radius:14px;padding:28px;width:320px}
  h1{margin:0 0 14px;font-size:20px;color:#4a2511}
  input{width:100%;padding:10px;margin:6px 0 12px;border:1px solid #e6ddd0;border-radius:8px;font-size:15px;box-sizing:border-box}
  button{width:100%;background:#4a2511;color:#fff;border:0;border-radius:8px;padding:11px;font-weight:600;cursor:pointer;font-size:15px}
  .err{color:#b00020;font-size:14px;margin-bottom:10px}
</style></head><body><div class="box">
<h1>kapeh.anne — Admin</h1>
<?php if (!$hasAdmin): ?>
  <p>No admin account yet. Open <a href="setup_admin.php">setup_admin.php</a> to create one.</p>
<?php else: ?>
  <?php if ($loginError): ?><div class="err"><?= h($loginError) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="action" value="login">
    <label>Username</label><input name="username" required autofocus autocomplete="username">
    <label>Password</label><input name="password" type="password" required autocomplete="current-password">
    <button>Log in</button>
  </form>
<?php endif; ?>
</div></body></html>
<?php
    exit;
}

/* ---------- actions (logged-in only, CSRF-protected) ---------- */
$STATUSES = ['pending', 'preparing', 'ready', 'done', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('Invalid request. Go back and refresh the page.');
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $_POST['status'] ?? '';
        if ($id > 0 && in_array($st, $STATUSES, true)) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $st, $id);
            $stmt->execute();
        }
    } elseif ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE products SET available = 1 - available WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
    }
    $back = (string)($_POST['back'] ?? '');
    if (!preg_match('/^admin\.php(\?[A-Za-z0-9=&_-]*)?$/', $back)) $back = 'admin.php'; // no open redirects
    header('Location: ' . $back);
    exit;
}

/* ---------- page data ---------- */
$view = ($_GET['view'] ?? 'orders') === 'menu' ? 'menu' : 'orders';
$self = 'admin.php';

if ($view === 'orders') {
    $f = $_GET['f'] ?? 'active';
    $filters = ['active' => 'Active', 'pending' => 'Pending', 'preparing' => 'Preparing',
                'ready' => 'Ready', 'done' => 'Done', 'cancelled' => 'Cancelled', 'all' => 'All'];
    if (!isset($filters[$f])) $f = 'active';

    if ($f === 'active')      { $where = "status IN ('pending','preparing','ready')"; $order = 'ASC'; }
    elseif ($f === 'all')     { $where = '1';                                          $order = 'DESC'; }
    else                      { $where = "status = '" . $f . "'";                      $order = 'DESC'; } // $f is whitelisted above

    $orders = $conn->query("SELECT * FROM orders WHERE $where ORDER BY id $order LIMIT 100")->fetch_all(MYSQLI_ASSOC);

    $itemsByOrder = [];
    if ($orders) {
        $ids = implode(',', array_map('intval', array_column($orders, 'id')));
        $res = $conn->query(
            "SELECT oi.*, p.name FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id IN ($ids) ORDER BY oi.id"
        );
        while ($r = $res->fetch_assoc()) $itemsByOrder[$r['order_id']][] = $r;
    }

    $today = $conn->query(
        "SELECT COUNT(*) c, COALESCE(SUM(total),0) t FROM orders
         WHERE DATE(created_at) = CURDATE() AND status <> 'cancelled'"
    )->fetch_assoc();
    $maxId = (int)$conn->query("SELECT COALESCE(MAX(id),0) FROM orders")->fetch_row()[0];
    $waiting = (int)$conn->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending','preparing','ready')")->fetch_row()[0];
} else {
    $cats  = $conn->query("SELECT * FROM categories ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
    $prods = $conn->query("SELECT * FROM products ORDER BY category_id, id")->fetch_all(MYSQLI_ASSOC);
}

$next = ['pending' => ['preparing', 'Start preparing'], 'preparing' => ['ready', 'Mark ready'], 'ready' => ['done', 'Mark done']];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin | kapeh.anne</title>
<style>
  :root{--brown:#4a2511;--mid:#8b6542;--cream:#f5f0e8;--peach:#fbdcc0;--line:#e6ddd0}
  *{box-sizing:border-box}
  body{margin:0;font-family:'Segoe UI',Arial,sans-serif;background:var(--cream);color:#1e1409}
  header{background:var(--brown);color:#fff;padding:12px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
  header b{font-size:18px}
  header nav a{color:var(--peach);text-decoration:none;margin-left:16px;font-weight:600;font-size:14px}
  header nav a.on{color:#fff;border-bottom:2px solid var(--peach)}
  main{max-width:1000px;margin:auto;padding:20px}
  .stats{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px}
  .stat{background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px 18px;min-width:150px}
  .stat small{color:var(--mid);display:block} .stat b{font-size:22px;color:var(--brown)}
  .tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
  .tabs a{padding:7px 14px;border-radius:20px;border:1px solid var(--line);background:#fff;color:var(--brown);text-decoration:none;font-size:14px}
  .tabs a.on{background:var(--brown);color:#fff;border-color:var(--brown)}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:14px}
  .card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px}
  .top{display:flex;justify-content:space-between;align-items:baseline;gap:8px}
  .top b{font-size:17px;color:var(--brown)} .time{color:#9a8672;font-size:12px}
  .cust{margin:2px 0 8px;font-weight:600}
  ul{margin:0 0 10px;padding-left:18px;font-size:14px} li small{color:#7a6652}
  .foot{display:flex;justify-content:space-between;align-items:center;margin-top:8px}
  .badge{font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase}
  .s-pending{background:#fff1c9;color:#8a6200}.s-preparing{background:#dbe9ff;color:#1b4b99}
  .s-ready{background:#d6f5de;color:#1b6e2d}.s-done{background:#eee;color:#666}.s-cancelled{background:#fde0e0;color:#a11}
  .btns{display:flex;gap:6px;margin-top:10px}
  button{font-family:inherit;border:0;border-radius:8px;padding:8px 12px;font-weight:600;cursor:pointer;font-size:13px}
  .go{background:var(--brown);color:#fff;flex:1} .no{background:#fde0e0;color:#a11}
  .empty{text-align:center;color:#9a8672;padding:40px 0}
  h3{margin:22px 0 8px;color:var(--brown)}
  .row{display:flex;justify-content:space-between;align-items:center;background:#fff;border:1px solid var(--line);border-radius:10px;padding:9px 14px;margin-bottom:6px}
  .row.off{opacity:.6}
  .on-btn{background:#d6f5de;color:#1b6e2d}.off-btn{background:#eee;color:#666}
</style>
<?php if ($view === 'orders'): ?>
<script>
/* Live updates every 10s (no full reload) + a beep when a NEW order arrives. */
let soundOn = false, ctx = null;
function beep() {
  if (!soundOn || !ctx) return;
  [0, 0.28].forEach(t => {
    const o = ctx.createOscillator(), g = ctx.createGain();
    o.frequency.value = 880; o.connect(g); g.connect(ctx.destination);
    g.gain.setValueAtTime(0.25, ctx.currentTime + t);
    g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + t + 0.22);
    o.start(ctx.currentTime + t); o.stop(ctx.currentTime + t + 0.24);
  });
}
function toggleSound() {
  soundOn = !soundOn;
  if (soundOn) { ctx = ctx || new (window.AudioContext || window.webkitAudioContext)(); beep(); }
  document.getElementById('snd').textContent = soundOn ? '🔔 Sound on' : '🔕 Sound off';
}
function setTitle() {
  const el = document.getElementById('live');
  const n = el ? el.dataset.waiting : 0;
  document.title = (n > 0 ? '(' + n + ') ' : '') + 'Admin | kapeh.anne';
}
async function refreshLive() {
  try {
    const res  = await fetch(location.href, { credentials: 'same-origin' });
    const html = await res.text();
    const doc  = new DOMParser().parseFromString(html, 'text/html');
    const next = doc.getElementById('live');
    const cur  = document.getElementById('live');
    if (!next || !cur) return;                       // e.g. session expired -> leave page as is
    if (parseInt(next.dataset.max) > parseInt(cur.dataset.max)) beep();
    cur.innerHTML = next.innerHTML;
    cur.dataset.max = next.dataset.max;
    cur.dataset.waiting = next.dataset.waiting;
    setTitle();
  } catch (e) { /* offline: try again next time */ }
}
setInterval(refreshLive, 10000);
window.addEventListener('DOMContentLoaded', setTitle);
</script>
<?php endif; ?>
</head><body>
<header>
  <b>☕ kapeh.anne admin</b>
  <nav>
    <a href="<?= $self ?>" class="<?= $view === 'orders' ? 'on' : '' ?>">Orders</a>
    <a href="<?= $self ?>?view=menu" class="<?= $view === 'menu' ? 'on' : '' ?>">Menu availability</a>
    <a href="index.php" target="_blank">View shop</a>
    <?php if ($view === 'orders'): ?><a href="#" id="snd" onclick="toggleSound();return false">🔕 Sound off</a><?php endif; ?>
    <a href="<?= $self ?>?logout=1">Log out</a>
  </nav>
</header>
<main>

<?php if ($view === 'orders'): ?>
<div id="live" data-max="<?= $maxId ?>" data-waiting="<?= $waiting ?>">
  <div class="stats">
    <div class="stat"><small>Waiting / in progress</small><b><?= $waiting ?></b></div>
    <div class="stat"><small>Orders today</small><b><?= (int)$today['c'] ?></b></div>
    <div class="stat"><small>Sales today</small><b><?= peso($today['t']) ?></b></div>
  </div>

  <div class="tabs">
    <?php foreach ($filters as $k => $label): ?>
      <a href="<?= $self ?>?f=<?= $k ?>" class="<?= $f === $k ? 'on' : '' ?>"><?= h($label) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (!$orders): ?>
    <div class="empty">No orders here.</div>
  <?php else: ?>
  <div class="grid">
    <?php foreach ($orders as $o): ?>
      <div class="card">
        <div class="top"><b>#<?= (int)$o['id'] ?></b><span class="time"><?= h(date('M j, g:i A', strtotime($o['created_at']))) ?></span></div>
        <div class="cust"><?= h($o['customer_name']) ?></div>
        <div class="time" style="margin:-4px 0 8px;font-size:13px">
          <?= ($o['order_type'] ?? 'pickup') === 'dine_in'
                ? '🪑 Table ' . h($o['table_no'])
                : '🛍️ Pickup' . (($o['phone'] ?? '') !== '' ? ' · ' . h($o['phone']) : '') ?>
        </div>
        <ul>
          <?php foreach ($itemsByOrder[$o['id']] ?? [] as $it): ?>
            <li><?= (int)$it['quantity'] ?>× <?= h($it['name']) ?>
              <?php $extra = trim(($it['option_choice'] ?? '') . ((($it['option_choice'] ?? '') && ($it['addons'] ?? '')) ? ', ' : '') . ($it['addons'] ?? '')); ?>
              <?php if ($extra !== ''): ?><br><small><?= h($extra) ?></small><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="foot"><b><?= peso($o['total']) ?></b><span class="badge s-<?= h($o['status']) ?>"><?= h($o['status']) ?></span></div>

        <?php if (isset($next[$o['status']])): ?>
        <div class="btns">
          <form method="post" style="flex:1;display:flex">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="status">
            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><input type="hidden" name="status" value="<?= $next[$o['status']][0] ?>">
            <input type="hidden" name="back" value="<?= h($self . '?f=' . $f) ?>">
            <button class="go"><?= h($next[$o['status']][1]) ?></button>
          </form>
          <form method="post" onsubmit="return confirm('Cancel order #<?= (int)$o['id'] ?>?')">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="status">
            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><input type="hidden" name="status" value="cancelled">
            <input type="hidden" name="back" value="<?= h($self . '?f=' . $f) ?>">
            <button class="no">Cancel</button>
          </form>
        </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div><!-- /#live -->

<?php else: ?>
  <p style="color:#7a6652">Mark items as <b>Sold out</b> when you run out. Customers can't order them until you turn them back on.</p>
  <?php foreach ($cats as $c): ?>
    <h3><?= h($c['name']) ?></h3>
    <?php foreach ($prods as $p): if ((int)$p['category_id'] !== (int)$c['id']) continue; ?>
      <div class="row <?= $p['available'] ? '' : 'off' ?>">
        <span><?= h($p['name']) ?> <small style="color:#9a8672">· <?= peso($p['price']) ?></small></span>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="toggle">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="back" value="<?= $self ?>?view=menu">
          <button class="<?= $p['available'] ? 'on-btn' : 'off-btn' ?>"><?= $p['available'] ? 'Available' : 'Sold out' ?></button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
<?php endif; ?>

</main></body></html>
