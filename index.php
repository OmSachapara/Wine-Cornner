<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = DB::pdo();
// Featured: highest rating desc (NULL last), in stock
$featured = $pdo->query("SELECT p.*, (SELECT image_url FROM product_images i WHERE i.product_id=p.id AND i.is_primary=1 LIMIT 1) as image FROM products p WHERE stock > 0 ORDER BY (rating IS NULL) ASC, rating DESC, created_at DESC LIMIT 8")->fetchAll();
// New arrivals: newest created
$newArrivals = $pdo->query("SELECT p.*, (SELECT image_url FROM product_images i WHERE i.product_id=p.id AND i.is_primary=1 LIMIT 1) as image FROM products p ORDER BY created_at DESC LIMIT 8")->fetchAll();

render('views/home.php', [
	'featured' => $featured,
	'newArrivals' => $newArrivals,
]);
