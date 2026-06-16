<div class="row justify-content-center">
	<div class="col-12 col-md-6 col-lg-5">
		<h1 class="h4 mb-4">Create Account</h1>
		<?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= e($errors['general']) ?></div><?php endif; ?>
		<form method="post" class="vstack gap-3">
			<?= csrf_field() ?>
			<div>
				<label class="form-label">Full name</label>
				<input type="text" name="name" class="form-control" value="<?= e($values['name']) ?>">
			</div>
			<div>
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= e($values['email']) ?>">
			</div>
			<div class="row g-3">
				<div class="col-12 col-md-6">
					<label class="form-label">Password</label>
					<input type="password" name="password" class="form-control">
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label">Confirm</label>
					<input type="password" name="confirm" class="form-control">
				</div>
			</div>
			<button class="btn btn-wine w-100">Register</button>
			<p class="small mb-0">Already have an account? <a href="<?= e(base_url('auth/login.php')) ?>">Login</a></p>
		</form>
	</div>
</div>
