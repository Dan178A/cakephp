<?php $this->layout = 'donaciones'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-custom-950 fw-bold">
                    <i class="fas fa-list-alt me-2"></i>
                    Registro de Donaciones
                </h2>
                <div>
                    <?php echo $this->Html->link(
                        '<i class="fas fa-plus me-2"></i>Nueva Donación', 
                        array('controller' => 'donaciones', 'action' => 'index'),
                        array('class' => 'btn btn-success me-2', 'escape' => false)
                    ); ?>
                    <button class="btn btn-info" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Imprimir
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <?php if (!empty($estadisticas)): ?>
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-custom-100 border-0">
                        <div class="card-body text-center">
                            <h3 class="text-custom-900 fw-bold"><?php echo $estadisticas['total_donaciones']; ?></h3>
                            <p class="text-custom-600 mb-0">Total Donaciones</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-custom-100 border-0">
                        <div class="card-body text-center">
                            <h3 class="text-custom-900 fw-bold">$<?php echo number_format($estadisticas['total_recaudado'], 2); ?></h3>
                            <p class="text-custom-600 mb-0">Total Recaudado</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-custom-100 border-0">
                        <div class="card-body text-center">
                            <h3 class="text-custom-900 fw-bold">
                                <?php 
                                // Mostrar total de donaciones monetarias de forma simple
                                echo !empty($estadisticas['por_tipo']) ? count($estadisticas['por_tipo']) : 0;
                                ?>
                            </h3>
                            <p class="text-custom-600 mb-0">Tipos de Donación</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-custom-100 border-0">
                        <div class="card-body text-center">
                            <h3 class="text-custom-900 fw-bold">
                                <?php echo date('Y'); ?>
                            </h3>
                            <p class="text-custom-600 mb-0">Año Actual</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabla de donaciones -->
            <div class="card border-custom-200">
                <div class="card-header bg-custom-100 border-custom-200">
                    <h5 class="mb-0 text-custom-800">
                        <i class="fas fa-table me-2"></i>
                        Listado de Donaciones 
                        <?php if (!empty($donaciones)): ?>
                            <span class="badge bg-custom-600 text-custom-50"><?php echo count($donaciones); ?></span>
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($donaciones)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-custom-100">
                                <tr>
                                    <th class="text-custom-800">ID</th>
                                    <th class="text-custom-800">Donante</th>
                                    <th class="text-custom-800">Email</th>
                                    <th class="text-custom-800">Tipo</th>
                                    <th class="text-custom-800">Monto</th>
                                    <th class="text-custom-800">Fecha</th>
                                    <th class="text-custom-800">Estado</th>
                                    <th class="text-custom-800">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($donaciones as $donacion): ?>
                                <tr>
                                    <td class="text-custom-700">#<?php echo $donacion['Donacion']['id']; ?></td>
                                    <td class="text-custom-800 fw-semibold">
                                        <?php if ($donacion['Donacion']['es_anonima']): ?>
                                            <span class="badge bg-custom-400 text-custom-50">Anónimo</span>
                                        <?php else: ?>
                                            <?php echo h($donacion['Donacion']['donante_nombre']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-custom-600">
                                        <?php echo $donacion['Donacion']['es_anonima'] ? '-' : h($donacion['Donacion']['donante_email']); ?>
                                    </td>
                                    <td>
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
                                    </td>
                                    <td class="text-custom-800 fw-bold">
                                        <?php 
                                        switch($donacion['Donacion']['tipo_donacion']) {
                                            case 'monetaria':
                                                echo '$' . number_format($donacion['Donacion']['monto'], 2);
                                                break;
                                            case 'tiempo':
                                                echo $donacion['Donacion']['monto'] . ' hrs';
                                                break;
                                            default:
                                                echo '$' . number_format($donacion['Donacion']['monto'], 2);
                                        }
                                        ?>
                                    </td>
                                    <td class="text-custom-600">
                                        <?php echo date('d/m/Y', strtotime($donacion['Donacion']['fecha_donacion'])); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success text-white">
                                            <?php echo ucfirst($donacion['Donacion']['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <?php echo $this->Html->link(
                                                '<i class="fas fa-eye"></i>', 
                                                array('controller' => 'donaciones', 'action' => 'ver', $donacion['Donacion']['id']),
                                                array(
                                                    'class' => 'btn btn-primary btn-sm',
                                                    'escape' => false,
                                                    'title' => 'Ver detalles'
                                                )
                                            ); ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-custom-400 mb-3"></i>
                        <h5 class="text-custom-600">No se encontraron donaciones</h5>
                        <p class="text-custom-500">
                            Aún no se han registrado donaciones en el sistema.
                        </p>
                        <?php echo $this->Html->link(
                            '<i class="fas fa-plus me-2"></i>Registrar Primera Donación', 
                            array('controller' => 'donaciones', 'action' => 'index'),
                            array('class' => 'btn btn-warning btn-lg', 'escape' => false)
                        ); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>