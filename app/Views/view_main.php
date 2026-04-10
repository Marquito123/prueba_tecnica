<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-2">Dashboard</h1>
            <p class="text-muted">Bienvenido al Sistema de Gestión de Usuarios</p>
        </div>
    </div>

    <!-- Main Action Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-users fa-4x text-primary"></i>
                    </div>
                    <h3 class="h4 mb-3">Gestión de Usuarios</h3>
                    <p class="text-muted mb-4">
                        Administra y gestiona los usuarios del sistema. Crea, edita y visualiza información detallada.
                    </p>
                    <a href="<?php echo base_url('usuarios/crear'); ?>" class="btn btn-primary btn-lg me-2 mb-2">
                        <i class="fas fa-plus-circle me-2"></i>Crear Usuario
                    </a>
                    <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-outline-primary btn-lg mb-2">
                        <i class="fas fa-list me-2"></i>Ver Listado
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-chart-bar fa-4x text-primary"></i>
                    </div>
                    <h3 class="h4 mb-3">Reportes y Análisis</h3>
                    <p class="text-muted mb-4">
                        Visualiza reportes detallados y exporta información de usuarios en formato Excel.
                    </p>
                    <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-primary btn-lg me-2 mb-2">
                        <i class="fas fa-eye me-2"></i>Ver Reportes
                    </a>
                    <a href="<?php echo base_url('usuarios/exportar-excel'); ?>" class="btn btn-outline-primary btn-lg mb-2">
                        <i class="fas fa-file-excel me-2"></i>Exportar
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
