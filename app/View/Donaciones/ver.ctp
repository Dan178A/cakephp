<?php $this->layout = 'donaciones'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-custom-950 fw-bold">
                    <i class="fas fa-eye me-2"></i>
                    Detalles de Donación #<?php echo $donacion['Donacion']['id']; ?>
                </h2>
                <div>
                    <?php echo $this->Html->link(
                        '<i class="fas fa-arrow-left me-2"></i>Volver al Listado', 
                        array('controller' => 'donaciones', 'action' => 'listar'),
                        array('class' => 'btn btn-secondary', 'escape' => false)
                    ); ?>
                </div>
            </div>

            <!-- Card principal -->
            <div class="card border-custom-200 shadow-sm">
                <div class="card-header bg-custom-100 border-custom-200">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0 text-custom-800">
                                <i class="fas fa-donation me-2"></i>
                                Información de la Donación
                            </h5>
                        </div>
                        <div class="col-auto">
                            <?php 
                            $tipoClases = array(
                                'monetaria' => 'bg-success',
                                'especie' => 'bg-info',
                                'tiempo' => 'bg-warning'
                            );
                            $tipoTextos = array(
                                'monetaria' => 'Monetaria',
                                'especie' => 'En Especie',
                                'tiempo' => 'Tiempo'
                            );
                            $tipo = $donacion['Donacion']['tipo_donacion'];
                            ?>
                            <span class="badge <?php echo $tipoClases[$tipo]; ?> text-white">
                                <?php echo $tipoTextos[$tipo]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información del donante -->
                        <div class="col-md-6">
                            <h6 class="text-custom-800 fw-bold mb-3">
                                <i class="fas fa-user me-2"></i>Información del Donante
                            </h6>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Nombre:</label>
                                <p class="text-custom-900 fw-bold">
                                    <?php if ($donacion['Donacion']['es_anonima']): ?>
                                        <span class="badge bg-custom-400 text-custom-50">
                                            <i class="fas fa-user-secret me-1"></i>Anónimo
                                        </span>
                                    <?php else: ?>
                                        <?php echo h($donacion['Donacion']['donante_nombre']); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Email:</label>
                                <p class="text-custom-700">
                                    <?php if ($donacion['Donacion']['es_anonima'] || empty($donacion['Donacion']['donante_email'])): ?>
                                        <span class="text-custom-500">-</span>
                                    <?php else: ?>
                                        <a href="mailto:<?php echo h($donacion['Donacion']['donante_email']); ?>" class="text-decoration-none">
                                            <?php echo h($donacion['Donacion']['donante_email']); ?>
                                        </a>
                                    <?php endif; ?>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Tipo de Donación:</label>
                                <p class="text-custom-700">
                                    <span class="badge <?php echo $tipoClases[$tipo]; ?> text-white">
                                        <i class="fas fa-tag me-1"></i>
                                        <?php echo $tipoTextos[$tipo]; ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Información de la donación -->
                        <div class="col-md-6">
                            <h6 class="text-custom-800 fw-bold mb-3">
                                <i class="fas fa-info-circle me-2"></i>Detalles de la Donación
                            </h6>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Monto/Valor:</label>
                                <div class="alert alert-success border-0 py-2 px-3">
                                    <h4 class="mb-0 text-success fw-bold">
                                        <?php 
                                        switch($donacion['Donacion']['tipo_donacion']) {
                                            case 'monetaria':
                                                echo '<i class="fas fa-dollar-sign me-1"></i>$' . number_format($donacion['Donacion']['monto'], 2) . ' USD';
                                                break;
                                            case 'tiempo':
                                                echo '<i class="fas fa-clock me-1"></i>' . $donacion['Donacion']['monto'] . ' horas';
                                                break;
                                            default:
                                                echo '<i class="fas fa-box me-1"></i>$' . number_format($donacion['Donacion']['monto'], 2);
                                        }
                                        ?>
                                    </h4>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Fecha de Donación:</label>
                                <p class="text-custom-700">
                                    <i class="fas fa-calendar me-2"></i>
                                    <?php echo date('d/m/Y', strtotime($donacion['Donacion']['fecha_donacion'])); ?>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-custom-600 fw-semibold">Estado:</label>
                                <p>
                                    <span class="badge bg-success text-white">
                                        <i class="fas fa-check-circle me-1"></i>
                                        <?php echo ucfirst($donacion['Donacion']['estado']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Motivo/Propósito -->
                    <hr class="border-custom-200">
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-custom-800 fw-bold mb-3">
                                <i class="fas fa-heart me-2"></i>Motivo / Propósito
                            </h6>
                            <div class="alert alert-light border-custom-200 bg-custom-50">
                                <p class="mb-0 text-custom-800 lh-base">
                                    <?php echo nl2br(h($donacion['Donacion']['motivo_proposito'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información del sistema -->
                    <hr class="border-custom-200">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-custom-500">
                                <i class="fas fa-clock me-1"></i>
                                Registrado: <?php echo date('d/m/Y H:i', strtotime($donacion['Donacion']['fecha_registro'])); ?>
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-custom-500">
                                <i class="fas fa-edit me-1"></i>
                                Última actualización: <?php echo date('d/m/Y H:i', strtotime($donacion['Donacion']['fecha_actualizacion'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Footer del card con acciones -->
                <div class="card-footer bg-custom-50 border-custom-200">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-custom-600">
                                <i class="fas fa-hashtag me-1"></i>
                                ID de la donación: <strong><?php echo $donacion['Donacion']['id']; ?></strong>
                            </small>
                        </div>
                        <div>
                            <button class="btn btn-info btn-sm me-2" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Imprimir
                            </button>
                            <?php echo $this->Html->link(
                                '<i class="fas fa-list me-1"></i>Ver Todas', 
                                array('controller' => 'donaciones', 'action' => 'listar'),
                                array('class' => 'btn btn-success btn-sm', 'escape' => false)
                            ); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón de regreso al formulario -->
            <div class="text-center mt-4">
                <?php echo $this->Html->link(
                    '<i class="fas fa-plus me-2"></i>Registrar Nueva Donación', 
                    array('controller' => 'donaciones', 'action' => 'index'),
                    array('class' => 'btn btn-success btn-lg', 'escape' => false)
                ); ?>
            </div>
        </div>
    </div>
</div>