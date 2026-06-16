<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function e(string $value): string {
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(float $amount): string {
	return '₹' . number_format($amount, 2);
}

function redirect(string $path): never {
	header('Location: ' . base_url($path));
	exit;
}

function render(string $view, array $data = []): void {
	extract($data, EXTR_SKIP);
	require __DIR__ . '/../partials/header.php';
	require __DIR__ . '/../' . ltrim($view, '/');
	require __DIR__ . '/../partials/footer.php';
}

function send_email(string $to, string $subject, string $message): void {
	$headers = 'From: ' . APP_EMAIL_FROM . "\r\n" . 'Content-Type: text/html; charset=UTF-8';
	@mail($to, $subject, $message, $headers);
}

function paginate(int $page, int $perPage, int $total): array {
	$pages = max(1, (int)ceil($total / $perPage));
	$page = max(1, min($page, $pages));
	$offset = ($page - 1) * $perPage;
	return ['page' => $page, 'pages' => $pages, 'offset' => $offset, 'limit' => $perPage];
}

function cart_recalculate(): void {
	$total = 0.0;
	foreach (($_SESSION['cart']['items'] ?? []) as $item) {
		$total += (float)$item['price'] * (int)$item['qty'];
	}
	$_SESSION['cart']['total'] = round($total, 2);
}
