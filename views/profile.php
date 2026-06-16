<h1 class="h4 mb-4">Your Profile</h1>
<?php if (!empty($_GET['updated'])): ?><div class="alert alert-success">Profile updated.</div><?php endif; ?>
<div class="row">
	<div class="col-12 col-md-7">
		<div class="card">
			<div class="card-body">
				<form method="post" class="vstack gap-3">
					<?= csrf_field() ?>
					<div>
						<label class="form-label">Full name</label>
						<input name="name" class="form-control" value="<?= e($values['name']) ?>">
						<?php if (!empty($errors['name'])): ?><div class="text-danger small">Required</div><?php endif; ?>
					</div>
					<div>
						<label class="form-label">Email</label>
						<input class="form-control" value="<?= e($values['email']) ?>" disabled>
					</div>
					<hr>
					<div class="row g-3">
						<div class="col-12 col-md-6">
							<label class="form-label">New password</label>
							<input type="password" name="password" class="form-control">
						</div>
						<div class="col-12 col-md-6">
							<label class="form-label">Confirm</label>
							<input type="password" name="confirm" class="form-control">
							<?php if (!empty($errors['password'])): ?><div class="text-danger small"><?= e($errors['password']) ?></div><?php endif; ?>
						</div>
					</div>
					<button class="btn btn-wine">Save Changes</button>
				</form>
			</div>
		</div>
	</div>
</div>
