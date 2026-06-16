<div class="row justify-content-center">
	<div class="col-12 col-md-6 col-lg-4">
		<h1 class="h4 mb-4">Login</h1>
		<?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= e($errors['general']) ?></div><?php endif; ?>
		<form method="post" class="vstack gap-3">
			<?= csrf_field() ?>
			<div>
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= e($values['email']) ?>">
			</div>
			<div>
				<label class="form-label">Password</label>
				<input type="password" name="password" class="form-control">
			</div>
			<button class="btn btn-wine w-100">Login</button>
			<p class="small mb-0">No account? <a href="<?= e(base_url('auth/register.php')) ?>">Register</a></p>
		</form>
	</div>
</div>
