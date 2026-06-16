<h1 class="h4 mb-4">Your Cart</h1>
<?php $items = $_SESSION['cart']['items'] ?? []; $total = $_SESSION['cart']['total'] ?? 0; ?>
<?php if (!$items): ?>
	<div class="alert alert-info">Your cart is empty. <a href="<?= e(base_url('catalog.php')) ?>">Continue shopping</a>.</div>
<?php else: ?>
	<form method="post" class="mb-4">
		<?= csrf_field() ?>
		<input type="hidden" name="action" value="update">
		<div class="table-responsive">
			<table class="table align-middle">
				<thead>
					<tr>
						<th>Product</th>
						<th style="width:120px;">Price</th>
						<th style="width:120px;">Qty</th>
						<th style="width:120px;">Subtotal</th>
						<th style="width:80px;"></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $it): $sub = (float)$it['price'] * (int)$it['qty']; ?>
						<tr>
							<td>
								<div class="d-flex align-items-center gap-3">
									<?php if ($it['image']): ?><img src="<?= e($it['image']) ?>" style="width:64px;height:64px;object-fit:cover;" class="rounded" alt="img"><?php endif; ?>
									<div>
										<strong><?= e($it['name']) ?></strong>
									</div>
								</div>
							</td>
							<td><?= money((float)$it['price']) ?></td>
							<td>
								<input type="number" class="form-control" name="qty[<?= (int)$it['id'] ?>]" value="<?= (int)$it['qty'] ?>" min="0">
							</td>
							<td><?= money($sub) ?></td>
							<td>
								<form method="post">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="remove">
									<input type="hidden" name="product_id" value="<?= (int)$it['id'] ?>">
									<button class="btn btn-sm btn-outline-danger">Remove</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<div class="d-flex justify-content-between align-items-center mt-3">
			<a class="btn btn-outline-dark" href="<?= e(base_url('catalog.php')) ?>">Continue Shopping</a>
			<div class="d-flex align-items-center gap-3">
				<strong class="me-2">Total: <?= money((float)$total) ?></strong>
				<button class="btn btn-dark" type="submit">Update Cart</button>
				<a class="btn btn-wine" href="<?= e(base_url('checkout.php')) ?>">Checkout</a>
			</div>
		</div>
	</form>
<?php endif; ?>
