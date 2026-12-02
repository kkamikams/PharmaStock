<?php
require_once __DIR__ . '/includes/security.php';
header('Location: ' . (current_user() ? 'dashboard' : 'login'));
exit;
