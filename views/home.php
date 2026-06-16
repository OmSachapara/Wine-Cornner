<section class="hero position-relative mb-5" style="background-image:url('<?= e(base_url('assets/img/hero-opus-one.jpg')) ?>');">
	<div class="overlay"></div>
	<div class="content">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<h1 class="display-5 fw-bold mb-3">Discover Exceptional Wines</h1>
				<p class="lead mb-4">Curated selection from legendary estates and rising stars.</p>
				<a href="<?= e(base_url('catalog.php')) ?>" class="btn btn-wine btn-lg">Shop Now</a>
			</div>
			<div class="col-lg-6">
				<div class="text-center">
					<img src="<?= e(base_url('images/wine-background-uk1erk0z2ou1t1w9.jpg')) ?>" alt="Premium Wine Collection" class="img-fluid rounded shadow-lg" style="max-height: 400px; width: auto;">
				</div>
			</div>
		</div>
	</div>
</section>

<section class="mb-5">
	<div class="d-flex align-items-center justify-content-between mb-3">
		<h2 class="h4 mb-0">Featured Wines</h2>
		<a href="<?= e(base_url('catalog.php')) ?>" class="text-decoration-none">View all</a>
	</div>
	<div class="row g-4">
		<?php foreach ($featured as $p): ?>
			<div class="col-6 col-md-3">
				<div class="card card-wine h-100">
					<?php if (!empty($p['image'])): ?>
						<img src="<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>">
					<?php endif; ?>
					<div class="card-body">
						<h3 class="h6 card-title mb-1"><?= e($p['name']) ?></h3>
						<p class="mb-1 small text-muted"><?= e($p['region'] ?? '') ?></p>
						<div class="d-flex align-items-center justify-content-between">
							<span class="price"><?= money((float)$p['price']) ?></span>
							<span class="badge bg-dark">⭐ <?= e((string)$p['rating']) ?></span>
						</div>
					</div>
					<div class="card-footer bg-white border-0">
						<a href="<?= e(base_url('product.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-sm btn-outline-dark w-100">View</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section>
	<div class="d-flex align-items-center justify-content-between mb-3">
		<h2 class="h4 mb-0">New Arrivals</h2>
	</div>
	<div class="row g-4">
		<?php foreach ($newArrivals as $p): ?>
			<div class="col-6 col-md-3">
				<div class="card card-wine h-100">
					<?php if (!empty($p['image'])): ?>
						<img src="<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>">
					<?php endif; ?>
					<div class="card-body">
						<h3 class="h6 card-title mb-1"><?= e($p['name']) ?></h3>
						<p class="mb-1 small text-muted"><?= e($p['region'] ?? '') ?></p>
						<div class="d-flex align-items-center justify-content-between">
							<span class="price"><?= money((float)$p['price']) ?></span>
							<span class="badge bg-dark">⭐ <?= e((string)$p['rating']) ?></span>
						</div>
					</div>
					<div class="card-footer bg-white border-0">
						<a href="<?= e(base_url('product.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-sm btn-outline-dark w-100">View</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
