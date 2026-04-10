<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('usuarios') ?>">Usuarios</a></li>
                    <li class="breadcrumb-item active">Nuevo Usuario</li>
                </ol>
            </nav>
            <h1 class="h2 mb-2">Registrar Nuevo Usuario</h1>
            <p class="text-muted">Complete el formulario para dar de alta un nuevo usuario en el sistema</p>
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
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Formulario de Registro</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('usuarios/guardar') ?>" method="post" id="formUsuario">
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
                                       placeholder="Ingrese el nombre"
                                       value="<?= old('nombre') ?>"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label for="apellidos" class="form-label fw-bold">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="apellidos" 
                                       name="apellidos" 
                                       placeholder="Ingrese los apellidos"
                                       value="<?= old('apellidos') ?>"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label for="sexo" class="form-label fw-bold">Sexo <span class="text-danger">*</span></label>
                                <select class="form-select" id="sexo" name="sexo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Masculino" <?= old('sexo') == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= old('sexo') == 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                    <option value="Otro" <?= old('sexo') == 'Otro' ? 'selected' : '' ?>>Otro</option>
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
                                           placeholder="ejemplo@correo.com"
                                           value="<?= old('email') ?>"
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
                                           placeholder="5512345678"
                                           value="<?= old('telefono') ?>"
                                           pattern="[0-9]{10,20}"
                                           required>
                                </div>
                                <small class="form-text text-muted">Solo números, mínimo 10 dígitos</small>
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
                                       placeholder="00000"
                                       value="<?= old('codigo_postal') ?>"
                                       pattern="[0-9]{5}"
                                       maxlength="5"
                                       required>
                                <small class="form-text text-muted">5 dígitos</small>
                            </div>
                            <div class="col-md-3">
                                <label for="colonia" class="form-label fw-bold">Colonia <span class="text-danger">*</span></label>
                                <select class="form-select" id="colonia" name="colonia" required>
                                    <option value="">Primero ingrese CP</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="municipio" class="form-label fw-bold">Municipio/Delegación <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="municipio" 
                                       name="municipio" 
                                       placeholder="Municipio"
                                       value="<?= old('municipio') ?>"
                                       readonly
                                       required>
                            </div>
                            <div class="col-md-3">
                                <label for="estado" class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="estado" 
                                       name="estado" 
                                       placeholder="Estado"
                                       value="<?= old('estado') ?>"
                                       readonly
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
                                    <option value="">Seleccione el tipo de usuario...</option>
                                    <option value="Administrativo" <?= old('tipo_usuario') == 'Administrativo' ? 'selected' : '' ?>>Administrativo</option>
                                    <option value="Administrativo-Operativo" <?= old('tipo_usuario') == 'Administrativo-Operativo' ? 'selected' : '' ?>>Administrativo-Operativo</option>
                                    <option value="Operativo" <?= old('tipo_usuario') == 'Operativo' ? 'selected' : '' ?>>Operativo</option>
                                </select>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="alert alert-info d-flex align-items-start border-0 mb-4">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="alert-heading fw-bold">Contraseña Automática</h6>
                                <p class="mb-0">
                                    Se generará automáticamente una contraseña segura de 8 caracteres alfanuméricos 
                                    con al menos una mayúscula y un carácter especial. La contraseña se mostrará 
                                    una sola vez después de crear el usuario.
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
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-2"></i>Guardar Usuario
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
        
        // Mostrar loading
        const selectColonia = document.getElementById('colonia');
        selectColonia.innerHTML = '<option value="">Cargando...</option>';
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                selectColonia.innerHTML = '';
                
                if (data && data.length > 0) {
                    // Crear un Set para evitar duplicados
                    const colonias = new Set();
                    
                    // Obtener municipio y estado del primer resultado
                    const municipio = data[0].response.municipio;
                    const estado = data[0].response.estado;
                    
                    // Recopilar todas las colonias
                    data.forEach(item => {
                        if (item.response && item.response.asentamiento) {
                            colonias.add(item.response.asentamiento);
                        }
                    });
                    
                    // Agregar opciones al select
                    if (colonias.size > 0) {
                        colonias.forEach(colonia => {
                            const option = document.createElement('option');
                            option.value = colonia;
                            option.textContent = colonia;
                            selectColonia.appendChild(option);
                        });
                    } else {
                        selectColonia.innerHTML = '<option value="">No se encontraron colonias</option>';
                    }
                    
                    // Establecer municipio y estado
                    document.getElementById('municipio').value = municipio || '';
                    document.getElementById('estado').value = estado || '';
                } else {
                    selectColonia.innerHTML = '<option value="">No se encontró información para este CP</option>';
                    alert('No se encontró información para este código postal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                selectColonia.innerHTML = '<option value="">Error al consultar</option>';
                alert('Error al consultar la API de códigos postales. Por favor, intente nuevamente.');
            });
    }
});

// Validación del formulario
document.getElementById('formUsuario').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let valid = true;
    let firstInvalid = null;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            valid = false;
            field.classList.add('is-invalid');
            if (!firstInvalid) firstInvalid = field;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!valid) {
        e.preventDefault();
        alert('Por favor, complete todos los campos obligatorios');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    }
});

// Remover clase is-invalid cuando se escribe
document.querySelectorAll('[required]').forEach(field => {
    field.addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });
});
</script>

<style>
.is-invalid {
    border-color: #dc3545 !important;
}
</style>
