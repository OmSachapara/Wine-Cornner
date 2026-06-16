<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = DB::pdo();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$id = (int)($_POST['id'] ?? 0);
	$status = (string)($_POST['status'] ?? 'pending');
	if (in_array($status, ['pending','processing','completed','cancelled'], true)) {
		$pdo->prepare('UPDATE orders SET status=?, updated_at=NOW() WHERE id=?')->execute([$status,$id]);
	}
	redirect('admin/orders.php');
}

$orders = $pdo->query('SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC')->fetchAll();

render('views/admin/orders.php', compact('orders'));
