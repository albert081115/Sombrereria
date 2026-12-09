<?php
$titulo_pagina = "Llaveros Artesanales";
include("includes/header.php");
require_once("../backend/php/bd/conexion.php");
?>

<main>
    <section class="banner-interno text-center">
        <div class="container">
            <h2 class="display-5 fw-bold text-white">Llaveros de Sombrero en Miniatura</h2>
            <p class="lead text-white-50 mb-0">Pequeñas obras de arte hechas a mano para recuerdos, eventos y regalos.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row align-items-center g-4 mb-5 caja-filtros">
            <div class="col-md-8">
                <h4 class="fw-bold mb-2">Pedidos Individuales y por Mayoreo</h4>
                <p class="mb-0">Nuestros llaveros miniatura son elaborados pieza por pieza en el taller. Contamos con precios especiales para bodas, bautizos, fiestas patronales y recuerdos turísticos.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="contacto.php?producto=Cotización+de+Llaveros+por+Mayoreo" class="btn-enviar text-decoration-none d-inline-block">Cotizar Mayoreo</a>
            </div>
        </div>

        <div class="grid-sombreros">
            <?php
            $sql = "SELECT * FROM productos WHERE id_categoria = 4";
            $resultado = $conexion->query($sql);

            if ($resultado && $resultado->num_rows > 0) {
                while ($llavero = $resultado->fetch_assoc()) {
                    $img = str_replace('../', '', $llavero['imagen_url']);
                    $nombre = htmlspecialchars($llavero['nombre'], ENT_QUOTES, 'UTF-8');
                    ?>
                    <article class="tarjeta d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-categoria">Miniatura Artesanal</span>
                                <span class="badge-stock mb-0"><?php echo (int)$llavero['stock']; ?> disp.</span>
                            </div>
                            <img src="<?php echo $img; ?>" alt="<?php echo $nombre; ?>" class="img-tarjeta">
                            <h4><?php echo $nombre; ?></h4>
                            <p class="precio my-2">$<?php echo number_format($llavero['precio'], 2); ?> MXN</p>
                            <p class="small"><?php echo htmlspecialchars($llavero['descripcion']); ?></p>
                        </div>
                        <a href="contacto.php?producto=<?php echo urlencode($llavero['nombre']); ?>" class="btn-3d mt-2">Solicitar</a>
                    </article>
                    <?php
                }
            }
            ?>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>