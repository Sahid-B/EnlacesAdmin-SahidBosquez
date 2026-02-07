<?php require __DIR__ . '/partials/header.php'; ?>

<!-- Añadimos Bootstrap 5 CDN para estilos de las tarjetas (puede coexistir con Tailwind) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h1>Dashboard de Estadísticas</h1>
    <hr>

    <?php if ($msg = \Framework\SessionManager::getFlash('alert')): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Tarjeta 1: Total de Links -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total de Links</div>
                <div class="card-body">
                    <h5 class="card-title" style="font-size: 2.5rem;">
                        <?php echo htmlspecialchars($stats->total_links); ?>
                    </h5>
                    <p class="card-text">Links registrados en el sistema.</p>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Total de Usuarios -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total de Usuarios</div>
                <div class="card-body">
                    <h5 class="card-title" style="font-size: 2.5rem;">
                        <?php echo htmlspecialchars($stats->total_users); ?>
                    </h5>
                    <p class="card-text">Usuarios registrados en la plataforma.</p>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Último Usuario -->
        <div class="col-md-4">
            <div class="card bg-light mb-3">
                <div class="card-header">Último Usuario Registrado</div>
                <div class="card-body">
                    <h5 class="card-title">
                        <?php echo htmlspecialchars($stats->last_user_email); ?>
                    </h5>
                    <p class="card-text">Email del usuario más reciente.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
