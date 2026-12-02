<?php
// Page layout top. Each page sets $page_title before including this file.
$u = current_user();
$unread = 0;
if ($u && $u['role'] === 'admin') {
    $unread = (int)db()->query('SELECT COUNT(*) FROM security_alerts WHERE is_read = 0')->fetchColumn();
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title ?? 'PharmaStock') ?> - PharmaStock</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?= $u ? 'app-shell' : 'auth-shell' ?>">
<?php if ($u): ?>
<header class="topbar">
  <div class="brand"><span class="brand-mark" aria-hidden="true">+</span>PharmaStock</div>
  <nav>
    <a class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard">Dashboard</a>
    <a class="<?= basename($_SERVER['PHP_SELF']) === 'medicines.php' || basename($_SERVER['PHP_SELF']) === 'medicine_form.php' ? 'active' : '' ?>" href="medicines">Medicines</a>
    <a class="<?= basename($_SERVER['PHP_SELF']) === 'stock.php' ? 'active' : '' ?>" href="stock">Stock In/Out</a>
    <?php if ($u['role'] === 'admin'): ?>
      <a class="<?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="users">Users</a>
      <a class="<?= basename($_SERVER['PHP_SELF']) === 'audit_view.php' ? 'active' : '' ?>" href="audit_view">Audit &amp; Alerts<?php if ($unread): ?> <span class="badge bad"><?= $unread ?></span><?php endif; ?></a>
      <a class="<?= in_array(basename($_SERVER['PHP_SELF']), ['backup.php', 'backup_download.php'], true) ? 'active' : '' ?>" href="backup">Backup</a>
    <?php endif; ?>
  </nav>
  <div class="who">
    <a href="change_password"><?= h($u['full_name']) ?></a>
    <form method="post" action="logout" class="inline"><?= csrf_field() ?><button class="btn small">Log out</button></form>
  </div>
</header>
<?php endif; ?>
<main class="container">
<?php if ($flash): ?><div class="alert <?= h($flash[0]) ?>"><?= h($flash[1]) ?></div><?php endif; ?>
