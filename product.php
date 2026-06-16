<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = DB::pdo();
$slug = (string)($_GET['slug'] ?? '');
if ($slug === '') redirect('catalog.php');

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
			cart_recalculate();
		}
		redirect('cart.php');
	}
}

$stmt = $pdo->prepare('SELECT * FROM products WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$product = $stmt->fetch();
if (!$product) redirect('catalog.php');

$images = $pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC');
$images->execute([(int)$product['id']]);
$images = $images->fetchAll();

$reviewsStmt = $pdo->prepare('SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id = ? ORDER BY r.created_at DESC');
$reviewsStmt->execute([(int)$product['id']]);
$reviews = $reviewsStmt->fetchAll();

render('views/product.php', compact('product','images','reviews'));
