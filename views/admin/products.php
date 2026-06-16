<?php if (!empty($_SESSION['admin_success'])): ?>
	<div class="alert alert-success alert-dismissible fade show">
		<i class="fas fa-check-circle"></i> <?= e($_SESSION['admin_success']) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	<?php unset($_SESSION['admin_success']); ?>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Products Management</h1>
	<div class="d-flex gap-2">
		<a href="<?= e(base_url('admin/products.php?action=new')) ?>" class="btn btn-success">
			<i class="fas fa-plus"></i> Add New Product
		</a>
		<a href="<?= e(base_url('admin/index.php')) ?>" class="btn btn-outline-secondary">
			<i class="fas fa-arrow-left"></i> Back to Dashboard
		</a>
	</div>
</div>
<div class="table-responsive">
	<table class="table align-middle">
		<thead>
			<tr>
				<th>#</th>
				<th>Image</th>
				<th>Name</th>
				<th>Price</th>
				<th>Stock</th>
				<th>Type</th>
				<th>Rating</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($products as $p): ?>
				<tr>
					<td><?= (int)$p['id'] ?></td>
					<td>
						<?php if (!empty($p['primary_image'])): ?>
							<img src="<?= e($p['primary_image']) ?>" alt="<?= e($p['name']) ?>" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
						<?php else: ?>
							<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="fas fa-image text-muted"></i>
							</div>
						<?php endif; ?>
					</td>
					<td>
						<div class="fw-bold"><?= e($p['name']) ?></div>
						<small class="text-muted"><?= e($p['region'] ?? 'No region') ?></small>
					</td>
					<td class="fw-bold text-success"><?= money((float)$p['price']) ?></td>
					<td>
						<span class="badge <?= (int)$p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
							<?= (int)$p['stock'] ?> <?= (int)$p['stock'] === 1 ? 'item' : 'items' ?>
						</span>
					</td>
					<td>
						<span class="badge bg-info"><?= e($p['wine_type']) ?></span>
					</td>
					<td>
						<?php if ($p['rating']): ?>
							<div class="d-flex align-items-center">
								<span class="text-warning"><?= str_repeat('★', floor($p['rating'])) ?></span>
								<span class="ms-1"><?= number_format($p['rating'], 1) ?></span>
							</div>
						<?php else: ?>
							<span class="text-muted">No rating</span>
						<?php endif; ?>
					</td>
					<td>
						<div class="btn-group" role="group">
							<a class="btn btn-sm btn-outline-success" href="<?= e(base_url('product.php?slug='.e($p['slug']))) ?>" target="_blank" title="View Product" data-bs-toggle="tooltip">
								<i class="fas fa-eye"></i>
							</a>
							<a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/products.php?action=edit&id='.(int)$p['id'])) ?>" title="Edit Product" data-bs-toggle="tooltip">
								<i class="fas fa-edit"></i>
							</a>
							<form method="post" action="<?= e(base_url('admin/products.php?id='.(int)$p['id'])) ?>" class="d-inline">
								<?= csrf_field() ?>
								<input type="hidden" name="do" value="delete">
								<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete \'<?= e($p['name']) ?>\'? This action cannot be undone.')" title="Delete Product" data-bs-toggle="tooltip">
									<i class="fas fa-trash-alt"></i>
								</button>
							</form>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<script>
// Initialize Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function() {
	var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
	var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
		return new bootstrap.Tooltip(tooltipTriggerEl);
	});
});
</script>
