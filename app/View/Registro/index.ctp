<div class="card shadow-sm border-rounded-2 bg-light mx-auto" style="max-width: 400px;">
    <div class="card-body p-4">
        <?php echo $this->Form->create('Registro', array(
            'type' => 'post',
            'id' => 'formularioRegistro',
            'inputDefaults' => array(
                'div' => false,
                'label' => false,
                'error' => false
            )
        )); ?>
        
        <h1 class="h3 mb-4 fw-bold text-body-emphasis text-center">Regístrate</h1>
        
        <div class="form-floating mb-3">
            <?php echo $this->Form->input('email', array(
                'type' => 'email',
                'class' => 'form-control',
                'id' => 'floatingInput',
                'placeholder' => 'samuel.alejandro66@gmail.com',
                'required' => true
            )); ?>
            <label for="floatingInput">Email</label>
            <div class="invalid-feedback" id="emailError"></div>
        </div>
        
        <div class="form-floating mb-3">
            <?php echo $this->Form->input('usuario', array(
                'type' => 'text',
                'class' => 'form-control',
                'id' => 'floatingName',
                'placeholder' => 'Samuel.66',
                'required' => true,
                'minlength' => 3,
                'maxlength' => 100
            )); ?>
            <label for="floatingName">Nombre de usuario</label>
            <div class="invalid-feedback" id="usuarioError"></div>
        </div>

        <div class="form-floating mb-3">
            <?php echo $this->Form->input('password', array(
                'type' => 'password',
                'class' => 'form-control',
                'id' => 'floatingPassword',
                'placeholder' => 'Password',
                'required' => true,
                'minlength' => 6
            )); ?>
            <label for="floatingPassword">Password</label>
            <div class="invalid-feedback" id="passwordError"></div>
            <div class="form-text">
                <small class="text-muted">Mínimo 6 caracteres</small>
            </div>
        </div>

        <div class="form-check text-start mb-3">
            <?php echo $this->Form->input('acepta_terminos', array(
                'type' => 'checkbox',
                'class' => 'form-check-input',
                'id' => 'flexCheckDefault',
                'value' => '1',
                'required' => true
            )); ?>
            <label class="form-check-label" for="flexCheckDefault">
                Acepto los términos y condiciones
            </label>
            <div class="invalid-feedback" id="terminosError"></div>
        </div>
        
        <?php echo $this->Form->submit('Registrarse', array(
            'class' => 'btn btn-outline-dark w-100 py-2',
            'id' => 'btnRegistrar'
        )); ?>
        
        <p class="mt-4 mb-2 text-body-secondary text-center">Registra cada aporte. Visualiza cada impacto. Todo en un solo sistema.</p>
        
        <?php echo $this->Form->end(); ?>
        
        <!-- Enlace para ver registros -->
        <div class="text-center mt-3">
            <?php echo $this->Html->link('Ver todos los registros', 
                array('action' => 'listar'), 
                array('class' => 'btn btn-sm btn-outline-secondary')
            ); ?>
        </div>
    </div>
</div>

