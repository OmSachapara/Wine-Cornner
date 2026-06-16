<div class="row g-4">
	<div class="col-12 col-md-6">
		<?php if (!empty($images)): $primary = $images[0]; ?>
			<img src="<?= e($primary['image_url']) ?>" class="img-fluid rounded mb-3" alt="<?= e($product['name']) ?>">
			<div class="d-flex gap-2 flex-wrap">
				<?php foreach ($images as $img): ?>
					<img src="<?= e($img['image_url']) ?>" class="rounded" style="width:90px;height:90px;object-fit:cover" alt="thumb">
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="col-12 col-md-6">
		<h1 class="h3 mb-1"><?= e($product['name']) ?></h1>
		<p class="mb-2 text-muted">
			<?= e($product['region'] ?? '') ?>
			<?php if ($product['year']): ?>
				&middot; <?= (int)$product['year'] ?>
			<?php endif; ?>
		</p>
		<p class="lead price mb-3"><?= money((float)$product['price']) ?></p>
		<p><?= nl2br(e((string)$product['description'])) ?></p>
		<p class="mb-3"><span class="badge bg-dark">⭐ <?= e((string)$product['rating']) ?></span> &nbsp; <span class="badge bg-secondary"><?= e($product['wine_type']) ?></span></p>
		<form method="post">
			<?= csrf_field() ?>
			<input type="hidden" name="action" value="add">
			<input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
			<div class="input-group mb-3" style="max-width:220px;">
				<input type="number" name="qty" value="1" min="1" class="form-control">
				<button class="btn btn-wine" type="submit">Add to Cart</button>
			</div>
		</form>
	</div>
</div>

<hr class="my-5">
<h2 class="h5 mb-3">Customer Reviews</h2>
<?php if (!$reviews): ?>
	<p class="text-muted">No reviews yet.</p>
<?php else: ?>
	<div class="vstack gap-3">
		<?php foreach ($reviews as $r): ?>
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between">
						<strong><?= e($r['user_name']) ?></strong>
						<span class="badge bg-dark">⭐ <?= (int)$r['rating'] ?></span>
					</div>
					<p class="mb-0 mt-2"><?= nl2br(e((string)$r['comment'])) ?></p>
					<p class="text-muted small mb-0 mt-2"><?= e($r['created_at']) ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
