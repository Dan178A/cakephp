<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Lista de Registros</h3>
                    <?php echo $this->Html->link('Nuevo Registro', 
                        array('action' => 'index'), 
                        array('class' => 'btn btn-light')
                    ); ?>
                </div>
                <div class="card-body">
                    <?php if (!empty($registros)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Email</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($registros as $registro): ?>
                                        <tr>
                                            <td><?php echo $registro['Registro']['id']; ?></td>
                                            <td><?php echo h($registro['Registro']['usuario']); ?></td>
                                            <td><?php echo h($registro['Registro']['email']); ?></td>
                                            <td>
                                                <span class="badge bg-success">Registrado</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <p class="text-muted">Total de registros: <?php echo count($registros); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="text-center">
                            <p class="text-muted">No hay registros guardados.</p>
                            <?php echo $this->Html->link('Crear primer registro', 
                                array('action' => 'index'), 
                                array('class' => 'btn btn-primary')
                            ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>