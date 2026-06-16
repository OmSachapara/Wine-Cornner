<?php $isEdit = (bool)$id; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">
		<i class="fas fa-<?= $isEdit ? 'edit' : 'plus' ?>"></i>
		<?= $isEdit ? 'Edit Product' : 'Add New Product' ?>
	</h1>
	<div class="d-flex gap-2">
		<a href="<?= e(base_url('admin/products.php')) ?>" class="btn btn-outline-secondary">
			<i class="fas fa-arrow-left"></i> Back to Products
		</a>
		<?php if ($isEdit): ?>
			<a href="<?= e(base_url('product.php?slug='.e($product['slug']))) ?>" target="_blank" class="btn btn-outline-info">
				<i class="fas fa-eye"></i> View Product
			</a>
		<?php endif; ?>
	</div>
</div>
<?php if (!empty($_SESSION['admin_errors'])): ?>
	<div class="alert alert-danger">
		<h6 class="alert-heading">Please fix the following errors:</h6>
		<ul class="mb-0">
			<?php foreach ($_SESSION['admin_errors'] as $error): ?>
				<li><?= e($error) ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php unset($_SESSION['admin_errors']); ?>
<?php endif; ?>

<div class="card">
	<div class="card-body">
		<form method="post" class="vstack gap-3" action="<?= e(base_url('admin/products.php'.($isEdit?'?id='.$id:''))) ?>" enctype="multipart/form-data">
			<?= csrf_field() ?>
			<input type="hidden" name="do" value="save">
			<div class="row g-3">
				<div class="col-12 col-md-8">
					<label class="form-label">Product Name <span class="text-danger">*</span></label>
					<input name="name" class="form-control" value="<?= e($product['name'] ?? '') ?>" required>
					<div class="form-text">Enter the full name of the wine product</div>
				</div>
				<div class="col-12 col-md-4">
					<label class="form-label">URL Slug <span class="text-danger">*</span></label>
					<input name="slug" class="form-control" value="<?= e($product['slug'] ?? '') ?>" required>
					<div class="form-text">URL-friendly version of the name (lowercase, hyphens)</div>
				</div>
			</div>
			<div>
				<label class="form-label">Product Description</label>
				<textarea name="description" rows="5" class="form-control" placeholder="Describe the wine's characteristics, tasting notes, and unique features..."><?= e($product['description'] ?? '') ?></textarea>
				<div class="form-text">Provide a detailed description of the wine's taste, aroma, and characteristics</div>
			</div>
			<div class="row g-3">
				<div class="col-6 col-md-3">
					<label class="form-label">Price <span class="text-danger">*</span></label>
					<div class="input-group">
						<span class="input-group-text">₹</span>
						<input type="number" step="0.01" name="price" class="form-control" value="<?= e((string)($product['price'] ?? '')) ?>" required>
					</div>
				</div>
				<div class="col-6 col-md-3">
					<label class="form-label">Wine Type <span class="text-danger">*</span></label>
					<select name="wine_type" class="form-select" required>
						<option value="">Select Type</option>
						<?php foreach (['Red','White','Rose','Sparkling','Dessert','Fortified'] as $t): ?>
							<option value="<?= e($t) ?>" <?= ($product['wine_type'] ?? '')===$t?'selected':'' ?>><?= e($t) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-6 col-md-3">
					<label class="form-label">Region</label>
					<input name="region" class="form-control" value="<?= e($product['region'] ?? '') ?>" placeholder="e.g., Bordeaux, France">
					<div class="form-text">Wine region or appellation</div>
				</div>
				<div class="col-6 col-md-3">
					<label class="form-label">Vintage Year</label>
					<input type="number" name="year" class="form-control" value="<?= e((string)($product['year'] ?? '')) ?>" min="1900" max="<?= date('Y') + 1 ?>">
					<div class="form-text">Year the wine was produced</div>
				</div>
			</div>
			<div class="row g-3">
				<div class="col-6 col-md-3">
					<label class="form-label">Rating</label>
					<div class="input-group">
						<input type="number" step="0.1" name="rating" class="form-control" value="<?= e((string)($product['rating'] ?? '')) ?>" min="0" max="5">
						<span class="input-group-text">/ 5.0</span>
					</div>
					<div class="form-text">Wine rating from 0.0 to 5.0</div>
				</div>
				<div class="col-6 col-md-3">
					<label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
					<input type="number" name="stock" class="form-control" value="<?= e((string)($product['stock'] ?? '0')) ?>" min="0" required>
					<div class="form-text">Number of bottles in stock</div>
				</div>
			</div>
			<hr>
			<div class="row g-3 align-items-end">
				<div class="col-12 col-md-8">
					<label class="form-label">Product Image</label>
					<input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
					<div class="form-text">Upload a high-quality image of the wine bottle (JPG, PNG, or WebP)</div>
				</div>
				<div class="col-12 col-md-4">
					<div class="form-check mt-4">
						<input class="form-check-input" type="checkbox" name="image_primary" id="imgPrimary">
						<label for="imgPrimary" class="form-check-label">Set as primary image</label>
					</div>
				</div>
			</div>
			<div class="d-flex gap-2">
				<button type="submit" class="btn btn-success">
					<i class="fas fa-save"></i> <?= $isEdit ? 'Update Product' : 'Create Product' ?>
				</button>
				<a href="<?= e(base_url('admin/products.php')) ?>" class="btn btn-outline-secondary">Cancel</a>
			</div>
		</form>
	</div>
</div>

<?php if (!empty($images)): ?>
	<div class="card mt-4">
		<div class="card-body">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<h2 class="h6 mb-0">
					<i class="fas fa-images"></i> Product Images
				</h2>
				<span class="badge bg-info"><?= count($images) ?> image<?= count($images) !== 1 ? 's' : '' ?></span>
			</div>
			<div class="row g-3">
				<?php foreach ($images as $img): ?>
					<div class="col-md-4 col-lg-3">
						<div class="card">
							<div class="card-img-top" style="height: 200px; overflow: hidden;">
								<img src="<?= e($img['image_url']) ?>" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Product Image">
							</div>
							<div class="card-body p-2">
								<?php if ((int)$img['is_primary'] === 1): ?>
									<span class="badge bg-success w-100 mb-2">
										<i class="fas fa-star"></i> Primary Image
									</span>
								<?php else: ?>
									<form method="post" action="<?= e(base_url('admin/products.php')) ?>" class="mb-2">
										<?= csrf_field() ?>
										<input type="hidden" name="do" value="set_primary">
										<input type="hidden" name="product_id" value="<?= (int)$id ?>">
										<input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
										<button class="btn btn-sm btn-outline-primary w-100">
											<i class="fas fa-star"></i> Set as Primary
										</button>
									</form>
								<?php endif; ?>
								<form method="post" action="<?= e(base_url('admin/products.php')) ?>">
									<?= csrf_field() ?>
									<input type="hidden" name="do" value="delete_image">
									<input type="hidden" name="product_id" value="<?= (int)$id ?>">
									<input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
									<button class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Are you sure you want to delete this image?')">
										<i class="fas fa-trash"></i> Delete
									</button>
								</form>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

