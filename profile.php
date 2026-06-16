<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$pdo = DB::pdo();
$user = current_user();
$errors = [];
$values = ['name'=>$user['name'],'email'=>$user['email'],'password'=>'','confirm'=>''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$values['name'] = trim((string)($_POST['name'] ?? ''));
	$values['password'] = (string)($_POST['password'] ?? '');
	$values['confirm'] = (string)($_POST['confirm'] ?? '');
	if ($values['name'] === '') $errors['name'] = 'Required';
	if (!$errors) {
		$stmt = $pdo->prepare('UPDATE users SET name = ?, updated_at = NOW() WHERE id = ?');
		$stmt->execute([$values['name'], (int)$user['id']]);
		$_SESSION['user']['name'] = $values['name'];
		if ($values['password'] !== '') {
			if ($values['password'] !== $values['confirm']) {
				$errors['password'] = 'Passwords do not match';
			} else {
				$stmt2 = $pdo->prepare('UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?');
				$stmt2->execute([password_hash_strong($values['password']), (int)$user['id']]);
			}
		}
		if (!$errors) {
			redirect('profile.php?updated=1');
		}
	}
}

render('views/profile.php', compact('values','errors'));
