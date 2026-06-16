<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function password_hash_strong(string $password): string {
	return password_hash($password, PASSWORD_DEFAULT);
}

function auth_register(string $name, string $email, string $password): array {
	$pdo = DB::pdo();
	$exists = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
	$exists->execute([$email]);
	if ($exists->fetch()) {
		return ['ok' => false, 'error' => 'Email already registered'];
	}
	$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
	$stmt->execute([$name, $email, password_hash_strong($password), 'customer']);
	return ['ok' => true];
}

function auth_login(string $email, string $password): array {
	$pdo = DB::pdo();
	$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$user = $stmt->fetch();
	if (!$user || !password_verify($password, (string)$user['password_hash'])) {
		return ['ok' => false, 'error' => 'Invalid credentials'];
	}
	$_SESSION['user'] = [
		'id' => (int)$user['id'],
		'name' => (string)$user['name'],
		'email' => (string)$user['email'],
		'role' => (string)$user['role'],
	];
	return ['ok' => true];
}

function auth_logout(): void {
	unset($_SESSION['user']);
}

function current_user(): ?array {
	return $_SESSION['user'] ?? null;
}

function is_admin(): bool {
	return (($_SESSION['user']['role'] ?? '') === 'admin');
}

function require_login(): void {
	if (!current_user()) redirect('auth/login.php');
}

function require_admin(): void {
	if (!is_admin()) redirect('index.php');
}
