<?php require_once __DIR__ . '/../config.php'; require_once __DIR__ . '/../includes/helpers.php'; require_once __DIR__ . '/../includes/auth.php'; $user = current_user(); ?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e(APP_NAME) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<link href="<?= e(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container">
		<a class="navbar-brand d-flex align-items-center" href="<?= e(base_url('index.php')) ?>">
			<img src="<?= e(base_url('images/Wine.png')) ?>" alt="Wine Corner Logo" class="me-2" style="height: 40px; width: auto;">
			<span>Wine Corner</span>
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarsExample">
			<ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('index.php')) ?>">Home</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('catalog.php')) ?>">Shop</a></li>
			</ul>
			<ul class="navbar-nav ms-auto">
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('cart.php')) ?>">Cart (₹<?= number_format($_SESSION['cart']['total'] ?? 0, 2) ?>)</a></li>
				<?php if ($user): ?>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e($user['name']) ?></a>
						<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
							<li><a class="dropdown-item" href="<?= e(base_url('profile.php')) ?>">Profile</a></li>
							<?php if (is_admin()): ?><li><a class="dropdown-item" href="<?= e(base_url('admin/index.php')) ?>">Admin</a></li><?php endif; ?>
							<li><hr class="dropdown-divider"></li>
							<li><a class="dropdown-item" href="<?= e(base_url('auth/logout.php')) ?>">Logout</a></li>
						</ul>
					</li>
				<?php else: ?>
					<li class="nav-item"><a class="nav-link" href="<?= e(base_url('auth/login.php')) ?>">Login</a></li>
					<li class="nav-item"><a class="nav-link" href="<?= e(base_url('auth/register.php')) ?>">Register</a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</nav>
<main class="flex-shrink-0">
	<div class="container my-4">
