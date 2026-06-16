<h1 class="h4 mb-4">Admin Dashboard</h1>
<div class="row g-4">
	<div class="col-12 col-md-4">
		<div class="card h-100">
			<div class="card-body">
				<h2 class="h5">Products</h2>
				<p>Manage wine inventory.</p>
				<a href="<?= e(base_url('admin/products.php')) ?>" class="btn btn-dark">Open</a>
			</div>
		</div>
	</div>
	<div class="col-12 col-md-4">
		<div class="card h-100">
			<div class="card-body">
				<h2 class="h5">Orders</h2>
				<p>View and process orders.</p>
				<a href="<?= e(base_url('admin/orders.php')) ?>" class="btn btn-dark">Open</a>
			</div>
		</div>
	</div>
	<div class="col-12 col-md-4">
		<div class="card h-100">
			<div class="card-body">
				<h2 class="h5">Customers</h2>
				<p>Manage customer accounts.</p>
				<a href="<?= e(base_url('admin/customers.php')) ?>" class="btn btn-dark">Open</a>
			</div>
		</div>
	</div>
</div>
