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
            <li class="nav-item"><a href="#" class="nav-link text-dark">Registrate</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Formulario</a></li>
            <li class="nav-item"><a href="#" class="nav-link active bg-dark" aria-current="page">Donaciones</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Acerca de nosotros</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-dark">Manual de ayuda</a></li>
            </ul>
         </header>
		</div>
		<div id="content">
			<?php echo $this->Flash->render(); ?>
			<?php echo $this->fetch('content'); ?>
		</div>
		<div id="footer">
			<!-- Footer  -->
		</div>
	</div>
    <?php
        echo $this->Html->script('jquery-3.6.0.min');
        echo $this->Html->script('bootstrap.bundle.min');
        echo $this->Html->script('donaciones');
    ?>
</body>
</html>