<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Orders</h1>
</div>
<div class="table-responsive">
	<table class="table align-middle">
		<thead>
			<tr>
				<th>#</th>
				<th>Customer</th>
				<th>Total</th>
				<th>Status</th>
				<th>Placed</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($orders as $o): ?>
				<tr>
					<td><?= (int)$o['id'] ?></td>
					<td><?= e($o['fullname']) ?><br><span class="text-muted small"><?= e($o['email']) ?></span></td>
					<td><?= money((float)$o['total']) ?></td>
					<td>
						<form method="post" class="d-flex gap-2 align-items-center" action="<?= e(base_url('admin/orders.php')) ?>">
							<?= csrf_field() ?>
							<input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
							<select name="status" class="form-select form-select-sm" style="width:auto;">
								<?php foreach(['pending','processing','completed','cancelled'] as $s): ?>
									<option value="<?= e($s) ?>" <?= $o['status']===$s?'selected':'' ?>><?= e(ucfirst($s)) ?></option>
								<?php endforeach; ?>
							</select>
							<button class="btn btn-sm btn-dark">Update</button>
						</form>
					</td>
					<td><?= e($o['created_at']) ?></td>
					<td class="text-end">
						<a class="btn btn-sm btn-outline-secondary" href="#" onclick="alert('Open order details page (not implemented)'); return false;">Details</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
