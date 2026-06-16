<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$errors = [];
$values = ['name'=>'','email'=>''];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$values['name'] = trim((string)($_POST['name'] ?? ''));
	$values['email'] = trim((string)($_POST['email'] ?? ''));
	$password = (string)($_POST['password'] ?? '');
	$confirm = (string)($_POST['confirm'] ?? '');
	if ($values['name'] === '' || $values['email'] === '' || $password === '' || $confirm === '') {
		$errors['general'] = 'All fields are required';
	} elseif ($password !== $confirm) {
		$errors['general'] = 'Passwords do not match';
	} else {
		$res = auth_register($values['name'], $values['email'], $password);
		if ($res['ok']) {
			$res2 = auth_login($values['email'], $password);
			redirect('index.php');
		} else {
			$errors['general'] = $res['error'] ?? 'Registration failed';
		}
	}
}

render('views/auth/register.php', compact('errors','values'));
