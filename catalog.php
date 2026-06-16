<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = DB::pdo();
$q = trim((string)($_GET['q'] ?? ''));
$type = (string)($_GET['type'] ?? '');
$region = (string)($_GET['region'] ?? '');
$min = (float)($_GET['min'] ?? 0);
$max = (float)($_GET['max'] ?? 0);
$rating = (float)($_GET['rating'] ?? 0);
$page = (int)($_GET['page'] ?? 1);
$perPage = 12;

$where = [];
$params = [];
if ($q !== '') { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($type !== '') { $where[] = 'wine_type = ?'; $params[] = $type; }
if ($region !== '') { $where[] = 'region LIKE ?'; $params[] = "%$region%"; }
if ($min > 0) { $where[] = 'price >= ?'; $params[] = $min; }
if ($max > 0) { $where[] = 'price <= ?'; $params[] = $max; }
if ($rating > 0) { $where[] = 'rating >= ?'; $params[] = $rating; }

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Proper count using prepared statement
$countStmt = $pdo->prepare("SELECT COUNT(*) AS c FROM products $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetch()['c'];

$pg = paginate($page, $perPage, $total);

$listStmt = $pdo->prepare("SELECT p.*, (SELECT image_url FROM product_images i WHERE i.product_id=p.id AND i.is_primary=1 LIMIT 1) as image FROM products p $whereSql ORDER BY created_at DESC LIMIT ? OFFSET ?");
$allParams = array_merge($params, [$pg['limit'], $pg['offset']]);
$listStmt->execute($allParams);
$products = $listStmt->fetchAll();

render('views/catalog.php', compact('products','q','type','region','min','max','rating','pg','total'));
