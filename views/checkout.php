<h1 class="h4 mb-4">Checkout</h1>
<?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= e($errors['general']) ?></div><?php endif; ?>
<div class="row g-4">
	<div class="col-12 col-lg-7">
		<div class="card">
			<div class="card-body">
				<form method="post" class="vstack gap-3">
					<?= csrf_field() ?>
					<div>
						<label class="form-label">Full name</label>
						<input name="fullname" class="form-control" value="<?= e($values['fullname']) ?>">
						<?php if (!empty($errors['fullname'])): ?><div class="text-danger small">Required</div><?php endif; ?>
					</div>
					<div>
						<label class="form-label">Address</label>
						<input name="address" class="form-control" value="<?= e($values['address']) ?>">
						<?php if (!empty($errors['address'])): ?><div class="text-danger small">Required</div><?php endif; ?>
					</div>
					<div class="row g-3">
						<div class="col-12 col-md-6">
							<label class="form-label">City</label>
							<input name="city" class="form-control" value="<?= e($values['city']) ?>">
							<?php if (!empty($errors['city'])): ?><div class="text-danger small">Required</div><?php endif; ?>
						</div>
						<div class="col-12 col-md-6">
							<label class="form-label">Country</label>
							<input name="country" class="form-control" value="<?= e($values['country']) ?>">
							<?php if (!empty($errors['country'])): ?><div class="text-danger small">Required</div><?php endif; ?>
						</div>
					</div>
					<div>
						<label class="form-label">Payment</label>
						<select name="payment_method" class="form-select">
							<option value="card" <?= $values['payment_method']==='card'?'selected':'' ?>>Credit/Debit Card</option>
							<option value="cod" <?= $values['payment_method']==='cod'?'selected':'' ?>>Cash on Delivery</option>
						</select>
					</div>
					<button class="btn btn-wine btn-lg">Place Order</button>
				</form>
			</div>
		</div>
	</div>
	<div class="col-12 col-lg-5">
		<div class="card">
			<div class="card-body">
				<h2 class="h6">Order Summary</h2>
				<ul class="list-unstyled vstack gap-2">
					<?php foreach ($items as $it): ?>
						<li class="d-flex justify-content-between">
							<span><?= e($it['name']) ?> × <?= (int)$it['qty'] ?></span>
							<span><?= money((float)$it['price'] * (int)$it['qty']) ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<hr>
				<div class="d-flex justify-content-between">
					<strong>Total</strong>
					<strong><?= money($total) ?></strong>
				</div>
			</div>
		</div>
	</div>
</div>
