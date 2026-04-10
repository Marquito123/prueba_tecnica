<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2 mb-2">Gestión de Usuarios</h1>
            <p class="text-muted">Administra y visualiza todos los usuarios del sistema</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="<?= base_url('usuarios/exportar-excel') ?>" class="btn btn-outline-primary me-2 mb-2">
                <i class="fas fa-file-excel me-2"></i>Exportar
            </a>
            <a href="<?= base_url('usuarios/crear') ?>" class="btn btn-primary mb-2">
                <i class="fas fa-plus-circle me-2"></i>Nuevo Usuario
            </a>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (session()->getFlashdata('password_generated')): ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-lg" role="alert" style="border-left: 5px solid #ffc107 !important;">
            <div class="d-flex align-items-start">
                <i class="fas fa-key fa-3x me-3 text-warning"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading fw-bold">
                        <i class="fas fa-exclamation-triangle me-2"></i>¡IMPORTANTE! Contraseña Generada
                    </h5>
                    <p class="mb-2">
                        El usuario ha sido creado exitosamente. Esta es la contraseña generada automáticamente:
                    </p>
                    <div class="bg-dark text-white p-3 rounded mb-2" style="font-family: monospace; font-size: 1.5rem; letter-spacing: 2px;">
                        <i class="fas fa-lock me-2"></i>
                        <strong><?= session()->getFlashdata('password_generated') ?></strong>
                        <button class="btn btn-sm btn-outline-light ms-3" onclick="copyPassword('<?= session()->getFlashdata('password_generated') ?>')">
                            <i class="fas fa-copy me-1"></i>Copiar
                        </button>
                    </div>
                    <p class="mb-0 text-danger fw-bold">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        ATENCIÓN: Esta contraseña solo se muestra UNA VEZ. Guárdela en un lugar seguro.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Usuarios</h6>
                            <h3 class="mb-0"><?= $pager->getTotal() ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Usuarios Activos</h6>
                            <h3 class="mb-0 text-success">
                                <?= count(array_filter($usuarios, function($u) { return $u['estatus'] == 'activo'; })) ?>
                            </h3>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Usuarios Inactivos</h6>
                            <h3 class="mb-0 text-danger">
                                <?= count(array_filter($usuarios, function($u) { return $u['estatus'] == 'inactivo'; })) ?>
                            </h3>
                        </div>
                        <div class="text-danger">
                            <i class="fas fa-user-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-list me-2"></i>Listado de Usuarios
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nombre Completo</th>
                            <th>Correo Electrónico</th>
                            <th>Teléfono</th>
                            <th>Tipo Usuario</th>
                            <th style="width: 120px;">Estatus</th>
                            <th style="width: 180px;" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($usuarios)): ?>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $usuario['id'] ?></td>
                                    <td><?= esc($usuario['nombre'] . ' ' . $usuario['apellidos']) ?></td>
                                    <td>
                                        <i class="fas fa-envelope text-muted me-1"></i>
                                        <?= esc($usuario['email']) ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-phone text-muted me-1"></i>
                                        <?= esc($usuario['telefono']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($usuario['tipo_usuario']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($usuario['estatus'] == 'activo'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Activo
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i>Inactivo
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('usuarios/ver/' . $usuario['id']) ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Ver detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('usuarios/editar/' . $usuario['id']) ?>" 
                                               class="btn btn-outline-warning" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($usuario['estatus'] == 'activo'): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="confirmarEliminacion(<?= $usuario['id'] ?>)"
                                                        title="Desactivar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                    <p class="text-muted mb-0">No hay usuarios registrados</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if (!empty($usuarios)): ?>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="text-muted mb-2 mb-md-0">
                        Mostrando <?= count($usuarios) ?> de <?= $pager->getTotal() ?> usuarios
                    </div>
                    <div>
                        <?= $pager->links() ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Está seguro de que desea desactivar este usuario?')) {
        window.location.href = '<?= base_url('usuarios/eliminar/') ?>' + id;
    }
}

function copyPassword(password) {
    // Crear un elemento temporal para copiar
    const tempInput = document.createElement('input');
    tempInput.value = password;
    document.body.appendChild(tempInput);
    tempInput.select();
    
    try {
        document.execCommand('copy');
        alert('¡Contraseña copiada al portapapeles!');
    } catch (err) {
        alert('No se pudo copiar la contraseña. Por favor, cópiela manualmente.');
    }
    
    document.body.removeChild(tempInput);
}

// Auto scroll al alert de contraseña si existe
document.addEventListener('DOMContentLoaded', function() {
    const passwordAlert = document.querySelector('.alert-warning');
    if (passwordAlert) {
        passwordAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>
