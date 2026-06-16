<div class="row g-4">
	<div class="col-12 col-lg-3">
		<div class="card">
			<div class="card-body">
				<h2 class="h5">Filter</h2>
				<form method="get" class="vstack gap-2">
					<input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search wines...">
					<select name="type" class="form-select">
						<option value="">All types</option>
						<?php foreach (['Red','White','Rose','Sparkling','Dessert','Fortified'] as $t): ?>
							<option value="<?= e($t) ?>" <?= $type===$t?'selected':'' ?>><?= e($t) ?></option>
						<?php endforeach; ?>
					</select>
					<input type="text" name="region" value="<?= e($region) ?>" class="form-control" placeholder="Region">
					<div class="d-flex gap-2">
						<input type="number" step="1000" name="min" value="<?= e((string)$min) ?>" class="form-control" placeholder="Min ₹">
						<input type="number" step="100000" name="max" value="<?= e((string)$max) ?>" class="form-control" placeholder="Max ₹">
					</div>
					<select name="rating" class="form-select">
						<option value="">Any rating</option>
						<?php foreach ([4.5,4,3.5,3] as $r): ?>
							<option value="<?= e((string)$r) ?>" <?= ((float)$rating)===$r?'selected':'' ?>><?= e((string)$r) ?>+ stars</option>
						<?php endforeach; ?>
					</select>
					<button class="btn btn-dark">Apply</button>
				</form>
			</div>
		</div>
	</div>
	<div class="col-12 col-lg-9">
		<div class="d-flex align-items-center justify-content-between mb-2">
			<h2 class="h5 mb-0">Results (<?= (int)$total ?>)</h2>
		</div>
		<div class="row g-4">
			<?php foreach ($products as $p): ?>
				<div class="col-6 col-md-4">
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
						<div class="card-footer bg-white border-0 d-grid gap-2">
							<a href="<?= e(base_url('product.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-sm btn-outline-dark">View</a>
							<form method="post" action="<?= e(base_url('cart.php')) ?>" class="d-grid">
								<?= csrf_field() ?>
								<input type="hidden" name="action" value="add">
								<input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
								<button class="btn btn-sm btn-wine">Add to cart</button>
							</form>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ($pg['pages']>1): ?>
			<nav class="mt-4">
				<ul class="pagination">
					<?php for($i=1;$i<=$pg['pages'];$i++): ?>
						<li class="page-item <?= $i===$pg['page']?'active':'' ?>">
							<a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
						</li>
					<?php endfor; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>
