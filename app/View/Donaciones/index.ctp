<div id="content">
            <div class="p-5 row align-items-center g-lg-2">
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3">Registra cada aporte. Visualiza cada impacto. Todo en un solo sistema.</h1>
        <p class="col-lg-10 fs-4">Para realizar tu donación, sigue estos simples pasos: primero ingresa tu correo electrónico y nombre de usuario; luego especifica el monto que deseas aportar; confirma tu información y haz clic en “registrar donacion”; finalmente, recibirás una confirmación y podrás visualizar tu aporte registrado en el sistema. Tu generosidad deja huella. Cada donación es un paso hacia el cambio.</p>
      </div>
<div class="card shadow-sm border-rounded-2 bg-light mx-auto" style="max-width: 450px;">
    <div class="card-body p-4">
        <?php echo $this->Form->create('Donacion', array(
            'type' => 'post',
            'id' => 'formularioDonacion',
            'inputDefaults' => array(
                'div' => false,
                'label' => false,
                'error' => false
            )
        )); ?>
        
        <h1 class="h3 mb-4 fw-bold text-body-emphasis text-center">Registrar Donación</h1>
        
        <div class="form-floating mb-3">
            <?php echo $this->Form->input('donante_nombre', array(
                'type' => 'text',
                'class' => 'form-control',
                'id' => 'floatingNombre',
                'placeholder' => 'Juan Pérez',
                'required' => true
            )); ?>
            <label for="floatingNombre">Nombre del donante</label>
            <div class="invalid-feedback" id="nombreError"></div>
        </div>
        
        <div class="form-floating mb-3">
            <?php echo $this->Form->input('donante_email', array(
                'type' => 'email',
                'class' => 'form-control',
                'id' => 'floatingEmail',
                'placeholder' => 'juan@ejemplo.com'
            )); ?>
            <label for="floatingEmail">Email</label>
            <div class="invalid-feedback" id="emailError"></div>
        </div>

        <div class="form-floating mb-3">
            <div class="input-group">
                <span class="input-group-text">$</span>
                <?php echo $this->Form->input('monto', array(
                    'type' => 'number',
                    'class' => 'form-control',
                    'id' => 'floatingMonto',
                    'placeholder' => '0.00',
                    'step' => '0.01',
                    'min' => '0.01',
                    'required' => true
                )); ?>
                <span class="input-group-text" id="monedaText">USD</span>
            </div>
            <div class="invalid-feedback" id="montoError"></div>
            <div class="form-text">
                <small class="text-muted">Monto de la donación</small>
            </div>
        </div>

        <div class="form-floating mb-3">
            <?php echo $this->Form->input('motivo_proposito', array(
                'type' => 'textarea',
                'class' => 'form-control',
                'id' => 'floatingMotivo',
                'placeholder' => 'Cuéntanos el motivo de tu donación...',
                'style' => 'height: 100px;',
                'required' => true
            )); ?>
            <label for="floatingMotivo">Motivo o propósito</label>
            <div class="invalid-feedback" id="motivoError"></div>
        </div>

        <div class="form-floating mb-3">
            <?php echo $this->Form->input('fecha_donacion', array(
                'type' => 'date',
                'class' => 'form-control',
                'id' => 'floatingFecha',
                'value' => date('Y-m-d'),
                'required' => true
            )); ?>
            <label for="floatingFecha">Fecha de donación</label>
            <div class="invalid-feedback" id="fechaError"></div>
        </div>

        <div class="form-check text-start mb-3">
            <?php echo $this->Form->input('es_anonima', array(
                'type' => 'checkbox',
                'class' => 'form-check-input',
                'id' => 'flexCheckAnonima',
                'value' => '1'
            )); ?>
            <label class="form-check-label" for="flexCheckAnonima">
                Mantener donación anónima
            </label>
        </div>
        
        <?php echo $this->Form->submit('Registrar Donación', array(
            'class' => 'btn btn-outline-dark w-100 py-2 mb-2',
            'id' => 'btnRegistrarDonacion'
        )); ?>
        
        <!-- Botón para ver registro de donaciones -->
        <?php echo $this->Html->link(
            '<i class="fas fa-list-alt me-2"></i>Ver Registro de Donaciones', 
            array('action' => 'listar'), 
            array(
                'class' => 'btn btn-outline-secondary w-100 py-2',
                'escape' => false
            )
        ); ?>
        
        <p class="mt-4 mb-2 text-body-secondary text-center">Tu generosidad hace la diferencia en nuestra comunidad.</p>
        
        <?php echo $this->Form->end(); ?>
    </div>
</div>

