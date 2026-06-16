<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$errors = [];
$values = ['email'=>''];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	$values['email'] = trim((string)($_POST['email'] ?? ''));
	$password = (string)($_POST['password'] ?? '');
	if ($values['email'] === '' || $password === '') {
		$errors['general'] = 'Email and password are required';
	} else {
		$res = auth_login($values['email'], $password);
		if ($res['ok']) redirect('index.php');
		$errors['general'] = $res['error'] ?? 'Login failed';
	}
}

render('views/auth/login.php', compact('errors','values'));
