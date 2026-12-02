<?php
require_once __DIR__ . '/includes/security.php';
require_login();
$pdo = db();
$u = current_user();

$total   = (int)$pdo->query('SELECT COUNT(*) FROM medicines')->fetchColumn();
$lowN    = (int)$pdo->query('SELECT COUNT(*) FROM medicines WHERE quantity <= reorder_level')->fetchColumn();
$expiredN = (int)$pdo->query('SELECT COUNT(*) FROM medicines WHERE expiry_date < CURDATE()')->fetchColumn();
$soonN   = (int)$pdo->query('SELECT COUNT(*) FROM medicines WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)')->fetchColumn();
$low  = $pdo->query('SELECT name, quantity, reorder_level, unit FROM medicines WHERE quantity <= reorder_level ORDER BY quantity LIMIT 8')->fetchAll();
$soon = $pdo->query('SELECT name, expiry_date, quantity FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date LIMIT 8')->fetchAll();
$alerts = $u['role'] === 'admin'
    ? $pdo->query('SELECT alert_type, details, ip_address, created_at FROM security_alerts WHERE is_read = 0 ORDER BY id DESC LIMIT 5')->fetchAll()
    : [];

$page_title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
  <div>
    <p class="eyebrow">Stock overview</p>
    <h1>Dashboard</h1>
    <p>Welcome back, <?= h($u['full_name']) ?>. Here&apos;s the latest across your pharmacy.</p>
  </div>
  <div class="heading-actions">
    <a class="btn" href="stock">Record stock movement</a>
    <a class="btn" href="medicines">View medicines</a>
  </div>
</div>
<?php if ($alerts): ?>
<div class="alert bad">
  <strong>Security alert!</strong> Unread intrusion alerts:
  <ul>
  <?php foreach ($alerts as $a): ?>
    <li><?= h($a['created_at']) ?> - <b><?= h($a['alert_type']) ?></b>: <?= h($a['details']) ?> (IP <?= h($a['ip_address']) ?>)</li>
  <?php endforeach; ?>
  </ul>
  <a href="audit_view?tab=alerts">Review all alerts</a>
</div>
<?php endif; ?>

<div class="stats">
  <div class="card stat"><span class="stat-label">Total medicines</span><span><?= $total ?></span></div>
  <div class="card stat warn"><span class="stat-label">Low stock</span><span><?= $lowN ?></span></div>
  <div class="card stat warn"><span class="stat-label">Expiring in 30 days</span><span><?= $soonN ?></span></div>
  <div class="card stat bad"><span class="stat-label">Expired</span><span><?= $expiredN ?></span></div>
</div>

<div class="two-col">
  <div class="card scroll"><h2>Low stock</h2>
    <table><tr><th>Medicine</th><th>Qty</th><th>Reorder at</th></tr>
    <?php foreach ($low as $r): ?>
      <tr><td><?= h($r['name']) ?></td><td><?= (int)$r['quantity'] ?> <?= h($r['unit']) ?></td><td><?= (int)$r['reorder_level'] ?></td></tr>
    <?php endforeach; if (!$low): ?><tr><td colspan="3" class="muted">Nothing low. Good.</td></tr><?php endif; ?>
    </table></div>
  <div class="card scroll"><h2>Expiring soon / expired</h2>
    <table><tr><th>Medicine</th><th>Expiry</th><th>Qty</th></tr>
    <?php foreach ($soon as $r): ?>
      <tr><td><?= h($r['name']) ?></td><td><?= h($r['expiry_date']) ?></td><td><?= (int)$r['quantity'] ?></td></tr>
    <?php endforeach; if (!$soon): ?><tr><td colspan="3" class="muted">Nothing expiring.</td></tr><?php endif; ?>
    </table></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
