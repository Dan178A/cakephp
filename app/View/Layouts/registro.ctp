<!DOCTYPE html>
<html>
<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo $this->fetch('title'); ?>
	</title>
	<?php
		echo $this->Html->meta('icon');
		echo $this->Html->css('bootstrap.min');
		echo $this->Html->css('style');
		echo $this->fetch('meta');
	?>
</head>
<body>
	<div id="container">
		<div id="header">
			<div class="container">
                <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
                <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
                 <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"></use></svg>
                <span class="fs-3 text-dark fw-bold">
                    <?php echo $this->Html->image('logo.png', array('alt' => 'DonAcción', 'width' => '40', 'height' => '40')); ?>
                    DonAcción
                </span>
                 </a>
            <ul class="nav nav-pills">
            <li class="nav-item"><a href="#" class="nav-link text-dark">Registrate</a></li>
            <li class="nav-item"><a href="#" class="nav-link active bg-dark" aria-current="page">Formulario</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Donaciones</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Acerca de nosotros</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Manual de ayuda</a></li>
            </ul>
    </header>
  </div>
		</div>
    <div id="content">
        <div class="container py-5">
            <?php echo $this->Flash->render(); ?>
            <?php echo $this->fetch('content'); ?>
        </div>
    </div>
            </div>
		</div>
		<div id="footer">
            <div class="container">
  <footer class="py-5">
    <div class="row">
      <div class="col-6 col-md-2 mb-3">
        <h5>Navegación</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Inicio</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Formulario</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Donaciones</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Acerca de</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Ayuda</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-2 mb-3">
        <h5>Donaciones</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Registrar</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Ver todas</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Reportes</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Estadísticas</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Exportar</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-2 mb-3">
        <h5>Soporte</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Manual</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Tutoriales</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQ</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Contacto</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Reportar error</a></li>
        </ul>
      </div>

      <div class="col-md-5 offset-md-1 mb-3">
        <form>
          <h5>Notificaciones</h5>
          <p>Recibe actualizaciones sobre nuevas donaciones y reportes.</p>
          <div class="d-flex flex-column flex-sm-row w-100 gap-2">
            <input type="email" class="form-control" placeholder="tu@email.com">
            <button class="btn btn-dark" type="button">Suscribirse</button>
          </div>
        </form>
      </div>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
      <p>© 2025 Diseño de Sistemas #4106, Samuel Alejandro, Ci 32.132.527.</p>
      <ul class="list-unstyled d-flex">
        <li class="ms-3"><a class="link-body-emphasis" href="#"><?php echo $this->Html->image('x.webp', array('alt' => 'Twitter/X', 'width' => '24', 'height' => '24')); ?></a></li>
        <li class="ms-3"><a class="link-body-emphasis" href="#"><?php echo $this->Html->image('instagram.png', array('alt' => 'Instagram', 'width' => '24', 'height' => '24')); ?></a></li>
        <li class="ms-3"><a class="link-body-emphasis" href="#"><?php echo $this->Html->image('facebook.png', array('alt' => 'Facebook', 'width' => '24', 'height' => '24')); ?></a></li>
      </ul>
    </div>
  </footer>
</div>
		</div>
	</div>
    <?php
        echo $this->Html->script('jquery-3.6.0.min');
        echo $this->Html->script('bootstrap.bundle.min');
        echo $this->Html->script('main');
    ?>
</body>
</html>
