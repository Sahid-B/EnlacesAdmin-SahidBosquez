<?php
require __DIR__ . '/partials/header.php';
?>
<div class="container mt-6">
	<div class="row">
		<div class="col-md-6 offset-md-3">
			<div class="card shadow-sm p-4">
				<h2 class="mb-3">Registrar usuario</h2>

				<?php if (!empty($errors)): ?>
					<div class="alert alert-danger">
						<?php foreach ($errors as $err): ?>
							<div><?= htmlspecialchars($err) ?></div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ($msg = \Framework\SessionManager::getFlash('alert')): ?>
					<div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
				<?php endif; ?>

				<form action="/register" method="POST">
					<div class="mb-3">
						<label class="form-label">Nombre</label>
						<input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Email</label>
						<input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Contraseña</label>
						<input type="password" name="password" class="form-control" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Confirmar Contraseña</label>
						<input type="password" name="password_confirmation" class="form-control" required>
					</div>

					<div class="d-flex justify-content-end">
						<button type="submit" class="btn btn-primary">Registrar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php
require __DIR__ . '/partials/footer.php';
?>