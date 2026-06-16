<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = DB::pdo();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$action = $_POST['action'] ?? '';
	if ($action === 'add') {
		$id = (int)($_POST['product_id'] ?? 0);
		$qty = max(1, (int)($_POST['qty'] ?? 1));
		$stmt = $pdo->prepare('SELECT id, name, price, (SELECT image_url FROM product_images WHERE product_id=products.id AND is_primary=1 LIMIT 1) AS image FROM products WHERE id = ? LIMIT 1');
		$stmt->execute([$id]);
		$p = $stmt->fetch();
		if ($p) {
			if (!isset($_SESSION['cart']['items'][$id])) {
				$_SESSION['cart']['items'][$id] = [
					'id' => (int)$p['id'],
					'name' => (string)$p['name'],
					'price' => (float)$p['price'],
					'qty' => 0,
					'image' => (string)($p['image'] ?? ''),
				];
			}
			$_SESSION['cart']['items'][$id]['qty'] += $qty;
		}
	}
	if ($action === 'update') {
		foreach (($_POST['qty'] ?? []) as $id => $q) {
			$id = (int)$id; $q = max(0, (int)$q);
			if ($q === 0) { unset($_SESSION['cart']['items'][$id]); }
			else if (isset($_SESSION['cart']['items'][$id])) { $_SESSION['cart']['items'][$id]['qty'] = $q; }
		}
	}
	if ($action === 'remove') {
		$id = (int)($_POST['product_id'] ?? 0);
		unset($_SESSION['cart']['items'][$id]);
	}
	cart_recalculate();
	redirect('cart.php');
}

render('views/cart.php');
