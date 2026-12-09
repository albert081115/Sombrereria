<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina . ' | Sombrerería Pol-Mar' : 'Sombrerería Pol-Mar'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<header class="sticky-top shadow-sm">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <a href="index.php" class="marca text-decoration-none">
            <img src="assets/img/logo.png" alt="Logo Pol-Mar" class="logo">
            <div>
                <h1>Sombrerería Pol-Mar</h1>
                <span class="subtitulo-marca">Tlapehuala, Guerrero</span>
            </div>
        </a>
        
        <nav>
            <ul>
                <li><a href="index.php" class="<?php echo $pagina_actual == 'index.php' ? 'activo' : ''; ?>">Inicio</a></li>
                <li><a href="catalogo.php" class="<?php echo $pagina_actual == 'catalogo.php' ? 'activo' : ''; ?>">Catálogo</a></li>
                <li><a href="historia.php" class="<?php echo $pagina_actual == 'historia.php' ? 'activo' : ''; ?>">Historia</a></li>
                <li><a href="llaveros.php" class="<?php echo $pagina_actual == 'llaveros.php' ? 'activo' : ''; ?>">Llaveros</a></li>
                <li><a href="contacto.php" class="<?php echo $pagina_actual == 'contacto.php' ? 'activo' : ''; ?>">Contacto</a></li>
            </ul>
        </nav>
    </div>
</header>