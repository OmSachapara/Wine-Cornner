<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = DB::pdo();

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf()) {
	if (($_POST['do'] ?? '') === 'save') {
		$data = [
			'name' => trim((string)($_POST['name'] ?? '')),
			'slug' => trim((string)($_POST['slug'] ?? '')),
			'description' => (string)($_POST['description'] ?? ''),
			'price' => (float)($_POST['price'] ?? 0),
			'wine_type' => (string)($_POST['wine_type'] ?? 'Red'),
			'region' => trim((string)($_POST['region'] ?? '')),
			'year' => $_POST['year'] !== '' ? (int)$_POST['year'] : null,
			'rating' => $_POST['rating'] !== '' ? (float)$_POST['rating'] : null,
			'stock' => (int)($_POST['stock'] ?? 0),
		];
		
		// Basic validation
		$errors = [];
		if (empty($data['name'])) $errors[] = 'Product name is required';
		if (empty($data['slug'])) $errors[] = 'Product slug is required';
		if ($data['price'] <= 0) $errors[] = 'Price must be greater than 0';
		if ($data['stock'] < 0) $errors[] = 'Stock cannot be negative';
		if ($data['rating'] !== null && ($data['rating'] < 0 || $data['rating'] > 5)) $errors[] = 'Rating must be between 0 and 5';
		
		// Check for duplicate slug
		$slugCheck = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
		$slugCheck->execute([$data['slug'], $id]);
		if ($slugCheck->fetch()) $errors[] = 'Product slug already exists';
		
		if (!empty($errors)) {
			$_SESSION['admin_errors'] = $errors;
			redirect('admin/products.php?action=' . ($id ? 'edit&id=' . $id : 'new'));
		}
		if ($id) {
			$stmt = $pdo->prepare('UPDATE products SET name=?, slug=?, description=?, price=?, wine_type=?, region=?, year=?, rating=?, stock=?, updated_at=NOW() WHERE id=?');
			$stmt->execute([$data['name'],$data['slug'],$data['description'],$data['price'],$data['wine_type'],$data['region'],$data['year'],$data['rating'],$data['stock'],$id]);
		} else {
			$stmt = $pdo->prepare('INSERT INTO products (name,slug,description,price,wine_type,region,year,rating,stock,created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())');
			$stmt->execute([$data['name'],$data['slug'],$data['description'],$data['price'],$data['wine_type'],$data['region'],$data['year'],$data['rating'],$data['stock']]);
			$id = (int)$pdo->lastInsertId();
		}

		// Handle optional image upload
		if (!empty($_FILES['image']['name']) && (int)$_FILES['image']['error'] === UPLOAD_ERR_OK) {
			$uploadDir = __DIR__ . '/../assets/uploads/products';
			if (!is_dir($uploadDir)) @mkdir($uploadDir, 0777, true);
			$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
			if (in_array($ext, ['jpg','jpeg','png','webp'], true)) {
				$filename = 'p' . $id . '-' . time() . '.' . $ext;
				$destPath = $uploadDir . '/' . $filename;
				if (@move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
					$imageRel = 'assets/uploads/products/' . $filename;
					if (!empty($_POST['image_primary'])) {
						$pdo->prepare('UPDATE product_images SET is_primary=0 WHERE product_id=?')->execute([$id]);
					}
					$pdo->prepare('INSERT INTO product_images (product_id,image_url,is_primary) VALUES (?,?,?)')
						->execute([$id, $imageRel, !empty($_POST['image_primary']) ? 1 : 0]);
					// Ensure at least one primary exists
					$chk = $pdo->prepare('SELECT COUNT(*) AS c FROM product_images WHERE product_id=? AND is_primary=1');
					$chk->execute([$id]);
					if ((int)$chk->fetch()['c'] === 0) {
						$pdo->prepare('UPDATE product_images SET is_primary=1 WHERE product_id=? ORDER BY id ASC LIMIT 1')->execute([$id]);
					}
				}
			}
		}

		$_SESSION['admin_success'] = $id ? 'Product updated successfully!' : 'Product created successfully!';
		redirect('admin/products.php?action=edit&id=' . $id);
	}
	if (($_POST['do'] ?? '') === 'delete' && $id) {
		$pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
		$_SESSION['admin_success'] = 'Product deleted successfully!';
		redirect('admin/products.php');
	}
	if (($_POST['do'] ?? '') === 'delete_image') {
		$imgId = (int)($_POST['image_id'] ?? 0);
		$img = $pdo->prepare('SELECT * FROM product_images WHERE id=? LIMIT 1');
		$img->execute([$imgId]);
		$row = $img->fetch();
		if ($row) {
			// Delete file if local relative path
			if (strpos($row['image_url'], 'assets/') === 0) {
				$full = __DIR__ . '/../' . $row['image_url'];
				if (is_file($full)) @unlink($full);
			}
			$pdo->prepare('DELETE FROM product_images WHERE id=?')->execute([$imgId]);
			// If it was primary, set another as primary
			if ((int)$row['is_primary'] === 1) {
				$pdo->prepare('UPDATE product_images SET is_primary=1 WHERE product_id=? ORDER BY id ASC LIMIT 1')->execute([(int)$row['product_id']]);
			}
		}
		redirect('admin/products.php?action=edit&id=' . (int)$_POST['product_id']);
	}
	if (($_POST['do'] ?? '') === 'set_primary') {
		$imgId = (int)($_POST['image_id'] ?? 0);
		$pid = (int)($_POST['product_id'] ?? 0);
		$pdo->prepare('UPDATE product_images SET is_primary=0 WHERE product_id=?')->execute([$pid]);
		$pdo->prepare('UPDATE product_images SET is_primary=1 WHERE id=? AND product_id=?')->execute([$imgId,$pid]);
		redirect('admin/products.php?action=edit&id=' . $pid);
	}
}

if ($action === 'edit' || $action === 'new') {
	$product = null;
	$images = [];
	if ($id) {
		$stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
		$stmt->execute([$id]);
		$product = $stmt->fetch();
		$imgStmt = $pdo->prepare('SELECT * FROM product_images WHERE product_id=? ORDER BY is_primary DESC, id ASC');
		$imgStmt->execute([$id]);
		$images = $imgStmt->fetchAll();
	}
	render('views/admin/product-form.php', compact('product','id','images'));
	exit;
}

// Get products with their primary images
$products = $pdo->query('
	SELECT p.*, pi.image_url as primary_image 
	FROM products p 
	LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1 
	ORDER BY p.created_at DESC
')->fetchAll();

render('views/admin/products.php', compact('products'));
