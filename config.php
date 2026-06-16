<?php

declare(strict_types=1);

// Application config
const APP_NAME = 'Wine Corner';
const APP_EMAIL_FROM = 'no-reply@wine-shop.local';

// Database config (update if your MySQL setup differs)
const DB_HOST = '127.0.0.1:4306';
const DB_PORT = 3306;
const DB_NAME = 'Wine_Cornner';
const DB_USER = 'root';
const DB_PASS = '';

// Base URL helper for links (assumes XAMPP root under /Wine_Shop_1)
function base_url(string $path = ''): string {
	$root = '/Wine_Cornner';
	$path = ltrim($path, '/');
	return $root . ($path ? '/' . $path : '');
}

// Start session early
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

// Error reporting in dev
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Simple autoload for includes
spl_autoload_register(function ($class): void {
	$map = [
		'db' => __DIR__ . '/includes/db.php',
		'helpers' => __DIR__ . '/includes/helpers.php',
		'auth' => __DIR__ . '/includes/auth.php',
	];
	$lower = strtolower($class);
	if (isset($map[$lower]) && file_exists($map[$lower])) {
		require_once $map[$lower];
	}
});

// Ensure cart structure exists in session
if (!isset($_SESSION['cart'])) {
	$_SESSION['cart'] = [
		'items' => [], // productId => ['id'=>, 'name'=>, 'price'=>, 'qty'=>, 'image'=>]
		'total' => 0.0,
	];
}

// CSRF token setup
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_field(): string {
	$token = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
	return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function verify_csrf(): bool {
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') return true;
	$token = $_POST['csrf_token'] ?? '';
	return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
