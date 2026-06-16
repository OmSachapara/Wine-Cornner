<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Customers</h1>
</div>
<div class="table-responsive">
	<table class="table align-middle">
		<thead>
			<tr>
				<th>#</th>
				<th>Name</th>
				<th>Email</th>
				<th>Role</th>
				<th>Joined</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($customers as $c): ?>
				<tr>
					<td><?= (int)$c['id'] ?></td>
					<td><?= e($c['name']) ?></td>
					<td><?= e($c['email']) ?></td>
					<td><?= e(ucfirst($c['role'])) ?></td>
					<td><?= e($c['created_at']) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
