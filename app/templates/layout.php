<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicación de Alimentos</title>
    <link rel="stylesheet" href="<?php echo Config::$mvc_vis_css; ?>">
</head>
<body>
    <header>
        <h1>Gestión de Alimentos</h1>
    </header>
    
    <nav>
        <a href="index.php?ctl=inicio">Inicio</a> |
        <a href="index.php?ctl=listar">Listar alimentos</a> |
        <a href="index.php?ctl=insertar">Insertar alimento</a> |
        <a href="index.php?ctl=buscar">Buscar por nombre</a> |
        <a href="index.php?ctl=buscarE">Buscar por energía</a> |
        <a href="index.php?ctl=buscarCombinada">Búsqueda combinada</a>
    </nav>
    
    <main>
        <?php echo $content; ?>
    </main>
    
    <footer>
        <p>&copy; 2024 - Aplicación de Alimentos MVC</p>
    </footer>
</body>
</html>