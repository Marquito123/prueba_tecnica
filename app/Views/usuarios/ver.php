<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('usuarios') ?>">Usuarios</a></li>
                    <li class="breadcrumb-item active">Detalle Usuario #<?= $usuario['id'] ?></li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="h2 mb-2">Detalle del Usuario</h1>
                    <p class="text-muted">Información completa del usuario #<?= $usuario['id'] ?></p>
                </div>
                <div>
                    <?php if ($usuario['estatus'] == 'activo'): ?>
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i>Activo
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6 px-3 py-2">
                            <i class="fas fa-times-circle me-1"></i>Inactivo
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Información Básica -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user me-2"></i>Información Básica
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">ID Usuario</label>
                            <p class="mb-0 fw-bold">#<?= esc($usuario['id']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Nombre Completo</label>
                            <p class="mb-0 fw-bold"><?= esc($usuario['nombre'] . ' ' . $usuario['apellidos']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Sexo</label>
                            <p class="mb-0"><?= esc($usuario['sexo']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Correo Electrónico</label>
                            <p class="mb-0">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <?= esc($usuario['email']) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Teléfono</label>
                            <p class="mb-0">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <?= esc($usuario['telefono']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dirección -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-map-marker-alt me-2"></i>Dirección
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Código Postal</label>
                            <p class="mb-0 fw-bold"><?= esc($usuario['codigo_postal']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Colonia</label>
                            <p class="mb-0"><?= esc($usuario['colonia']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Municipio/Delegación</label>
                            <p class="mb-0"><?= esc($usuario['municipio']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Estado</label>
                            <p class="mb-0"><?= esc($usuario['estado']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Información del Sistema -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-cog me-2"></i>Información del Sistema
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block">Tipo de Usuario</label>
                        <span class="badge bg-primary"><?= esc($usuario['tipo_usuario']) ?></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Fecha de Registro</label>
                        <p class="mb-0">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <?= date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) ?>
                        </p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small d-block">Última Actualización</label>
                        <p class="mb-0">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <?= $usuario['updated_at'] ? date('d/m/Y H:i', strtotime($usuario['updated_at'])) : 'N/A' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-tasks me-2"></i>Acciones
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('usuarios/editar/' . $usuario['id']) ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Editar Usuario
                        </a>
                        <?php if ($usuario['estatus'] == 'activo'): ?>
                            <button type="button" 
                                    class="btn btn-danger" 
                                    onclick="confirmarEliminacion(<?= $usuario['id'] ?>)">
                                <i class="fas fa-trash me-2"></i>Desactivar Usuario
                            </button>
                        <?php endif; ?>
                        <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver al Listado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Está seguro de que desea desactivar este usuario?')) {
        window.location.href = '<?= base_url('usuarios/eliminar/') ?>' + id;
    }
}
</script>
