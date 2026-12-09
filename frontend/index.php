<?php
$titulo_pagina = "Inicio";
include("includes/header.php");
require_once("../backend/php/bd/conexion.php");
?>

<main>
    <!-- HERO CON CARRUSEL -->
    <section class="seccion-hero d-flex flex-column align-items-center pt-4">
        <div id="cajaGigante" class="carousel slide carousel-fade" data-bs-ride="carousel" style="width: 90%; max-width: 1320px; height: 68vh; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.6);">
            <div class="carousel-inner h-100">
                <div class="carousel-item active h-100" data-bs-interval="3500">
                    <img src="assets/img/1ra_presentacion.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Trabajando la palma">
                </div>
                <div class="carousel-item h-100" data-bs-interval="3500">
                    <img src="assets/img/taller2.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Detalles a mano">
                </div>
                <div class="carousel-item h-100" data-bs-interval="3500">
                    <img src="assets/img/taller1.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Taller Pol-Mar">
                </div>
            </div>
        </div>

        <div class="texto-historia text-center mt-5">
            <span class="badge-dorado mb-2">Tradición de Tierra Caliente</span>
            <h2 class="display-4 fw-bold text-white">Calidad y Oficio Calentano</h2>
            <p class="lead text-white mt-3">
                Desde Tlapehuala, Guerrero para todo México. Palma seleccionada cosida a máquina con precisión, prensada en horma tradicional y detallada a mano.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                <a href="catalogo.php" class="btn-historia">Explorar Catálogo</a>
                <a href="historia.php" class="btn-historia-secundario">Conoce Nuestro Taller</a>
            </div>
        </div>
    </section>

    <!-- RESUMEN DE CATEGORÍAS -->
    <section class="py-5 container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Nuestras Líneas Artesanales</h2>
            <p>Selecciona la categoría que buscas para tu evento, trabajo diario o recuerdo especial.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="tarjeta h-100">
                    <img src="assets/img/sombrero1.jpg" alt="Sombreros Calentanos" class="img-tarjeta">
                    <h4>Sombreros Calentanos</h4>
                    <p>Horma tradicional de palma fina tejida a mano con acabado auténtico.</p>
                    <a href="catalogo.php?categoria=1" class="btn-enviar text-decoration-none d-inline-block mt-2">Ver Calentanos</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tarjeta h-100">
                    <img src="assets/img/sombrero2.jpg" alt="Gala y Charrería" class="img-tarjeta">
                    <h4>Gala y Charrería</h4>
                    <p>Piezas de máxima distinción y firmeza para cabalgatas y ceremonias.</p>
                    <a href="catalogo.php?categoria=2" class="btn-enviar text-decoration-none d-inline-block mt-2">Ver Gala</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tarjeta h-100">
                    <img src="assets/img/taller2.jpg" alt="Llaveros Miniatura" class="img-tarjeta">
                    <h4>Llaveros Miniatura</h4>
                    <p>Réplicas detalladas a mano ideales para recuerdos y regalos por mayoreo.</p>
                    <a href="llaveros.php" class="btn-enviar text-decoration-none d-inline-block mt-2">Ver Llaveros</a>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTOS DESTACADOS DESDE MYSQL -->
    <section class="seccion-alterna py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Piezas Destacadas del Taller</h2>
                    <p class="mb-0">Disponibles para entrega inmediata y envío nacional.</p>
                </div>
                <a href="catalogo.php" class="btn-enviar text-decoration-none">Ver los 12 productos →</a>
            </div>

            <div class="grid-sombreros">
                <?php
                $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                        FROM productos p 
                        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
                        WHERE p.id_categoria != 4 
                        LIMIT 3";
                $resultado = $conexion->query($sql);

                if ($resultado && $resultado->num_rows > 0) {
                    while ($producto = $resultado->fetch_assoc()) {
                        $img = str_replace('../', '', $producto['imagen_url']);
                        ?>
                        <article class="tarjeta d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge-categoria"><?php echo htmlspecialchars($producto['categoria_nombre']); ?></span>
                                    <span class="small fw-bold text-muted">Stock: <?php echo (int)$producto['stock']; ?></span>
                                </div>
                                <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="img-tarjeta">
                                <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                                <p class="precio my-2">$<?php echo number_format($producto['precio'], 2); ?> MXN</p>
                                <p class="small"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            </div>
                            <a href="contacto.php?producto=<?php echo urlencode($producto['nombre']); ?>" class="btn-3d mt-2">Solicitar Pieza</a>
                        </article>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>
</main>

<script>
    window.addEventListener('scroll', function() {
        var scrollPosicion = window.scrollY;
        var caja = document.getElementById('cajaGigante');
        if (caja && scrollPosicion < 600) {
            caja.style.opacity = 1 - (scrollPosicion / 500);
            caja.style.transform = 'scale(' + (1 - (scrollPosicion / 2000)) + ')';
        }
    });
</script>

<?php include("includes/footer.php"); ?>