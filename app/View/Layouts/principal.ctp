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
		echo $this->Html->css('custom-palette');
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
            <li class="badge d-flex align-items-center p-1 pe-2 text-white bg-dark border border-secondary-subtle rounded-pill">
            <img class="rounded-circle me-1" width="24" height="24" src="https://github.com/mdo.png" alt="">Registrate</li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Formulario</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Donaciones</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Acerca de nosotros</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Manual de ayuda</a></li>
            </ul>
    </header>
  </div>
		</div>
		<div id="content">
      <!--primera seccion-->
          <section class="py-2 bg-custom-950">
  <div class="container-fluid px-4">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-4">
      <div class="col-12 col-lg-6">
        <img src="app/webroot/img/donacion.webp" class="img-fluid rounded-3 shadow-lg" alt="donaciones" loading="lazy">
      </div>
      <div class="col-12 col-lg-6 text-center text-lg-start">
        <h1 class="display-5 text-custom-50 fw-bold lh-sm mb-4">Registra cada aporte. Visualiza cada impacto. Todo en un solo sistema.</h1>
        <p class="text-custom-200 fs-6 mb-4">
          Bienvenido a la plataforma inteligente de gestión de donaciones que transforma datos en acción. Un sistema ágil, accesible y confiable para registrar donaciones, mostrar resultados y fortalecer tu causa. Gestión clara, donantes comprometidos y transparencia total para que tu misión avance sin límites.
        </p>
        <div class="d-grid gap-2 d-md-flex justify-content-center justify-content-lg-start">
          <button type="button" class="btn btn-outline-light border-custom-600 text-custom-100 btn-lg px-4 border-2 btn-outline-custom">Empieza a registrar donaciones hoy</button>
        </div>
      </div>
    </div>
  </div>
</section>

      </div>
    </div>
    <section class="py-5 text-center container">
    <div class="row py-lg-5">
      <div class="col-lg-6 col-md-8 mx-auto">
        <h1 class="display-5 ps-1 fw-bold text-body-emphasis lh-1 mb-3">“Explora el corazón de cada causa. Conoce las historias, las metas y el impacto que juntos logramos.”</h1>
        <p class="lead ps-5">Este espacio digital conecta causas con corazones solidarios. Cada clic, cada historia, cada aporte… suma al cambio..</p>
      </div>
    </div>
  </section>
      <!-- album-->
 <div class="album py-5 bg-body-tertiary">
  <div class="container">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
      <!-- Tarjeta 1: Recaudación -->
      <div class="col">
        <div class="card shadow-sm rounded-4 h-100">
           <?php echo $this->Html->image('5.jpg', ['alt' => 'Logística de Coppel', 'class' => 'card-img-top', 'style' => 'height: 300px; object-fit: cover;']); ?>
          <div class="card-body rounded-bottom-4 d-flex flex-column">
            <p class="card-text flex-grow-1">Campaña de recaudación para apoyar la educación rural. Meta: $10,000.</p>
            <div class="d-flex justify-content-between align-items-center mt-auto">
              <button type="button" class="btn btn-sm btn-outline-primary">Conoce más…</button>
              <small class="text-body-secondary">Hace 2 días</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Tarjeta 2: Fundación -->
      <div class="col">
        <div class="card shadow-sm rounded-4 h-100">
          <?php echo $this->Html->image('2.webp', ['alt' => 'Logística de Coppel', 'class' => 'card-img-top', 'style' => 'height: 300px; object-fit: cover;']); ?>
          <div class="card-body rounded-bottom-4 d-flex flex-column">
            <p class="card-text flex-grow-1">Fundación Sonrisas trabaja con niños en situación vulnerable desde 2015.</p>
            <div class="d-flex justify-content-between align-items-center mt-auto">
              <button type="button" class="btn btn-sm btn-outline-primary">Conoce más…</button>
              <small class="text-body-secondary">Hace 1 semana</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Tarjeta 3: Artículo -->
      <div class="col">
        <div class="card shadow-sm rounded-4 h-100">
          <?php echo $this->Html->image('1.webp', ['alt' => 'Logística de Coppel', 'class' => 'card-img-top', 'style' => 'height: 300px; object-fit: cover;']); ?>
          <div class="card-body rounded-bottom-4 d-flex flex-column">
            <p class="card-text flex-grow-1">Nuevo artículo sobre sostenibilidad urbana publicado en nuestro blog.</p>
            <div class="d-flex justify-content-between align-items-center mt-auto">
              <button type="button" class="btn btn-sm btn-outline-primary">Conoce más…</button>
              <small class="text-body-secondary">Hace 3 horas</small>
            </div>
          </div>
        </div>
      </div>
         </div>
      </div>
    </div>
    <section class="py-5 text-center container">
    <div class="row py-lg-5">
      <div class="col-lg-6 col-md-8 mx-auto">
        <h1 class="display-5 ps-1 fw-bold text-body-emphasis lh-1 mb-3">“Seguridad que nunca duerme, para que puedas estar tranquilo.”</h1>
        <p class="lead ps-5">No deberías tener que preocuparte por los estafadores que roban información personal y los datos de tarjetas de crédito de tus donantes.
Por eso, nuestro equipo de seguridad dedicado trabaja 24/7, utilizando medidas avanzadas contra el fraude, para proteger tu campaña de ataques cibernéticos. ¿El resultado? Las organizaciones que se cambiaron a DonA han visto una drástica reducción en las tarifas por contracargos.</p>
      </div>
    </div>
  </section>

			<?php echo $this->Flash->render(); ?>

			<?php echo $this->fetch('content'); ?>
		</div>
    
		<div id="footer">
  <div class="container">
  <footer class="py-5">
    <div class="row">
      <div class="col-6 col-md-2 mb-3">
        <h5>Section</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-2 mb-3">
        <h5>Section</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-2 mb-3">
        <h5>Section</h5>
        <ul class="nav flex-column">
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
          <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
        </ul>
      </div>

      <div class="col-md-5 offset-md-1 mb-3">
        <form>
          <h5>Subscribe to our newsletter</h5>
          <p>Monthly digest of what's new and exciting from us.</p>
          <div class="d-flex flex-column flex-sm-row w-100 gap-2">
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
