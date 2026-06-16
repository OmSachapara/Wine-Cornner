<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$items = $_SESSION['cart']['items'] ?? [];
$total = (float)($_SESSION['cart']['total'] ?? 0);
if (!$items) {
	redirect('cart.php');
}

$errors = [];
$values = [
	'fullname' => current_user()['name'] ?? '',
	'address' => '',
	'city' => '',
	'country' => '',
	'payment_method' => 'card',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$values['fullname'] = trim((string)($_POST['fullname'] ?? ''));
	$values['address'] = trim((string)($_POST['address'] ?? ''));
	$values['city'] = trim((string)($_POST['city'] ?? ''));
	$values['country'] = trim((string)($_POST['country'] ?? ''));
	$values['payment_method'] = in_array($_POST['payment_method'] ?? 'card', ['card','cod'], true) ? (string)$_POST['payment_method'] : 'card';

	foreach (['fullname','address','city','country'] as $f) {
		if ($values[$f] === '') $errors[$f] = 'Required';
	}

	if (!$errors) {
		$pdo = DB::pdo();
		$pdo->beginTransaction();
		try {
			// Persist order
			$ins = $pdo->prepare('INSERT INTO orders (user_id,status,total,fullname,address,city,country,payment_method,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())');
			$ins->execute([
				(int)current_user()['id'], 'processing', $total,
				$values['fullname'],$values['address'],$values['city'],$values['country'],$values['payment_method']
			]);
			$orderId = (int)$pdo->lastInsertId();

			$itemStmt = $pdo->prepare('INSERT INTO order_items (order_id,product_id,name,price,quantity) VALUES (?,?,?,?,?)');
			$stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');

			foreach ($items as $it) {
				$itemStmt->execute([$orderId, (int)$it['id'], (string)$it['name'], (float)$it['price'], (int)$it['qty']]);
				$stockStmt->execute([(int)$it['qty'], (int)$it['id'], (int)$it['qty']]);
				if ($stockStmt->rowCount() === 0) {
					throw new RuntimeException('Insufficient stock for ' . $it['name']);
				}
			}

			$pdo->commit();

			// Send email
			$user = current_user();
			$summary = '';
			foreach ($items as $it) {
				$summary .= e($it['name']) . ' x ' . (int)$it['qty'] . ' — ' . money((float)$it['price'] * (int)$it['qty']) . '<br>';
			}
			$message = '<h3>Order Confirmation #' . $orderId . '</h3>' .
				'<p>Thank you for your order, ' . e($values['fullname']) . '.</p>' .
				'<p>' . $summary . '</p>' .
				'<p><strong>Total: ' . money($total) . '</strong></p>';
			send_email($user['email'], 'Your order #' . $orderId . ' at ' . APP_NAME, $message);

			// Clear cart
			$_SESSION['cart'] = ['items'=>[], 'total'=>0.0];
			redirect('order-confirmation.php?id=' . $orderId);
		} catch (Throwable $e) {
			$pdo->rollBack();
			$errors['general'] = $e->getMessage();
		}
	}
}

render('views/checkout.php', compact('items','total','errors','values'));
