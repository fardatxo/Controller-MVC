<?php ob_start() ?>
<h2><?php echo $params['mensaje']; ?></h2>
<p>Fecha: <?php echo $params['fecha']; ?></p>
<p>Bienvenido al sistema de gestión de alimentos. Utiliza el menú superior para navegar.</p>
<?php $content = ob_get_clean() ?>
<?php require __DIR__ . '/layout.php'; ?>