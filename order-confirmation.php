<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
$orderId = (int)($_GET['id'] ?? 0);
render('views/order-confirmation.php', compact('orderId'));
