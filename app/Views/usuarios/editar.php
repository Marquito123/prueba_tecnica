<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('usuarios') ?>">Usuarios</a></li>
                    <li class="breadcrumb-item active">Editar Usuario #<?= $usuario['id'] ?></li>
                </ol>
            </nav>
            <h1 class="h2 mb-2">Editar Usuario</h1>
            <p class="text-muted">Modifica la información del usuario #<?= $usuario['id'] ?></p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Alerts -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Errores de validación</h6>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Formulario de Edición</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('usuarios/actualizar/' . $usuario['id']) ?>" method="post" id="formUsuario">
                        <?= csrf_field() ?>
                        
                        <!-- Información Básica -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-user me-2"></i>Información Básica
                                </h5>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="nombre" class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="<?= old('nombre', $usuario['nombre']) ?>"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label for="apellidos" class="form-label fw-bold">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="apellidos" 
                                       name="apellidos" 
                                       value="<?= old('apellidos', $usuario['apellidos']) ?>"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label for="sexo" class="form-label fw-bold">Sexo <span class="text-danger">*</span></label>
                                <select class="form-select" id="sexo" name="sexo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Masculino" <?= old('sexo', $usuario['sexo']) == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= old('sexo', $usuario['sexo']) == 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                    <option value="Otro" <?= old('sexo', $usuario['sexo']) == 'Otro' ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Correo Electrónico <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           value="<?= old('email', $usuario['email']) ?>"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-bold">Teléfono <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" 
                                           class="form-control" 
                                           id="telefono" 
                                           name="telefono" 
                                           value="<?= old('telefono', $usuario['telefono']) ?>"
                                           pattern="[0-9]{10,20}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Dirección -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-map-marker-alt me-2"></i>Información de Dirección
                                </h5>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="codigo_postal" class="form-label fw-bold">Código Postal <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="codigo_postal" 
                                       name="codigo_postal" 
                                       value="<?= old('codigo_postal', $usuario['codigo_postal']) ?>"
                                       pattern="[0-9]{5}"
                                       maxlength="5"
                                       required>
                            </div>
                            <div class="col-md-3">
                                <label for="colonia" class="form-label fw-bold">Colonia <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="colonia" 
                                       name="colonia" 
                                       value="<?= old('colonia', $usuario['colonia']) ?>"
                                       required>
                            </div>
                            <div class="col-md-3">
                                <label for="municipio" class="form-label fw-bold">Municipio/Delegación <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="municipio" 
                                       name="municipio" 
                                       value="<?= old('municipio', $usuario['municipio']) ?>"
                                       required>
                            </div>
                            <div class="col-md-3">
                                <label for="estado" class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="estado" 
                                       name="estado" 
                                       value="<?= old('estado', $usuario['estado']) ?>"
                                       required>
                            </div>
                        </div>

                        <!-- Tipo de Usuario -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-user-tag me-2"></i>Tipo de Usuario
                                </h5>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="tipo_usuario" class="form-label fw-bold">Tipo de Usuario <span class="text-danger">*</span></label>
                                <select class="form-select" id="tipo_usuario" name="tipo_usuario" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Administrativo" <?= old('tipo_usuario', $usuario['tipo_usuario']) == 'Administrativo' ? 'selected' : '' ?>>Administrativo</option>
                                    <option value="Administrativo-Operativo" <?= old('tipo_usuario', $usuario['tipo_usuario']) == 'Administrativo-Operativo' ? 'selected' : '' ?>>Administrativo-Operativo</option>
                                    <option value="Operativo" <?= old('tipo_usuario', $usuario['tipo_usuario']) == 'Operativo' ? 'selected' : '' ?>>Operativo</option>
                                </select>
                            </div>
                        </div>

                        <!-- Warning Alert -->
                        <div class="alert alert-warning d-flex align-items-start border-0 mb-4">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <h6 class="alert-heading fw-bold">Nota Importante</h6>
                                <p class="mb-0">
                                    La contraseña del usuario no se modifica en esta edición. 
                                    Si necesitas cambiar la contraseña, contacta al administrador del sistema.
                                </p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <a href="<?= base_url('usuarios') ?>" class="btn btn-secondary px-4">
                                        <i class="fas fa-times me-2"></i>Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-warning px-4">
                                        <i class="fas fa-save me-2"></i>Actualizar Usuario
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// API Copomex con token
document.getElementById('codigo_postal').addEventListener('blur', function() {
    const cp = this.value;
    
    if (cp.length === 5) {
        const token = 'b67a7d45-dbd9-46a1-8d5a-296d718ffccc';
        const url = `https://api.copomex.com/query/info_cp/${cp}?token=${token}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    const municipio = data[0].response.municipio;
                    const estado = data[0].response.estado;
                    
                    document.getElementById('municipio').value = municipio || '';
                    document.getElementById('estado').value = estado || '';
                } else {
                    console.log('No se encontró información para este código postal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
});

// Validación del formulario
document.getElementById('formUsuario').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let valid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            valid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!valid) {
        e.preventDefault();
        alert('Por favor, complete todos los campos obligatorios');
    }
});
</script>

<style>
.is-invalid {
    border-color: #dc3545 !important;
}
</style>
