<?php
$titulo_pagina = "Catálogo de Sombreros";
include("includes/header.php");
require_once("../backend/php/bd/conexion.php");

$cat_filtro = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
?>

<main>
    <!-- BANNER DE PÁGINA -->
    <section class="banner-interno text-center">
        <div class="container">
            <h2 class="display-5 fw-bold text-white">Catálogo Oficial de Sombreros</h2>
            <p class="lead text-white-50 mb-0">Explora nuestras líneas de palma fina, gala y trabajo diario.</p>
        </div>
    </section>

    <section class="container py-5">
        <!-- BARRA DE FILTROS Y BUSCADOR -->
        <div class="caja-filtros mb-5">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8 d-flex flex-wrap gap-2">
                    <a href="catalogo.php" class="btn-filtro <?php echo $cat_filtro === 0 ? 'activo' : ''; ?>">Todos</a>
                    <?php
                    $res_cat = $conexion->query("SELECT * FROM categorias WHERE id_categoria != 4");
                    while ($cat = $res_cat->fetch_assoc()) {
                        $clase_activa = ($cat_filtro === (int)$cat['id_categoria']) ? 'activo' : '';
                        echo '<a href="catalogo.php?categoria=' . $cat['id_categoria'] . '" class="btn-filtro ' . $clase_activa . '">' . htmlspecialchars($cat['nombre']) . '</a>';
                    }
                    ?>
                </div>
                <div class="col-lg-4">
                    <input type="text" id="buscadorCatalogo" class="form-control" placeholder="Buscar modelo por nombre...">
                </div>
            </div>
        </div>

        <!-- CUADRÍCULA DE PRODUCTOS -->
        <div class="grid-sombreros" id="contenedorProductos">
            <?php
            $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                    FROM productos p 
                    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
                    WHERE p.id_categoria != 4";
            if ($cat_filtro > 0) {
                $sql .= " AND p.id_categoria = " . $cat_filtro;
            }
            $sql .= " ORDER BY p.id_producto ASC";

            $resultado = $conexion->query($sql);

            if ($resultado && $resultado->num_rows > 0) {
                while ($producto = $resultado->fetch_assoc()) {
                    $img = str_replace('../', '', $producto['imagen_url']);
                    $nombre = htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8');
                    $descripcion = htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8');
                    $categoria = htmlspecialchars($producto['categoria_nombre'] ?? 'Artesanal', ENT_QUOTES, 'UTF-8');
                    $precio = number_format($producto['precio'], 2);
                    $stock = (int)$producto['stock'];
                    ?>
                    <article class="tarjeta item-producto d-flex flex-column justify-content-between" data-nombre="<?php echo strtolower($nombre); ?>">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-categoria"><?php echo $categoria; ?></span>
                                <span class="badge-stock mb-0"><?php echo $stock; ?> disponibles</span>
                            </div>
                            <img src="<?php echo $img; ?>" alt="<?php echo $nombre; ?>" class="img-tarjeta">
                            <h4><?php echo $nombre; ?></h4>
                            <p class="precio my-2">$<?php echo $precio; ?> MXN</p>
                            <p class="small"><?php echo $descripcion; ?></p>
                        </div>

                        <div class="pt-2">
                            <button type="button"
                                    class="btn-3d"
                                    onclick="abrirDetalle(this)"
                                    data-nombre="<?php echo $nombre; ?>"
                                    data-categoria="<?php echo $categoria; ?>"
                                    data-precio="$<?php echo $precio; ?> MXN"
                                    data-descripcion="<?php echo $descripcion; ?>"
                                    data-imagen="<?php echo $img; ?>"
                                    data-stock="<?php echo $stock; ?>">
                                Ver Detalle
                            </button>
                        </div>
                    </article>
                    <?php
                }
            } else {
                echo "<p class='text-center'>No se encontraron sombreros en esta categoría.</p>";
            }
            ?>
        </div>
    </section>
</main>

<!-- ESTILOS Y MODAL INDEPENDIENTE -->
<style>
    .fondo-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }
    .fondo-modal.abierto {
        display: flex;
    }
    .caja-modal {
        background-color: #f4ecd8;
        color: #3b2a1a;
        width: 100%;
        max-width: 470px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.45);
    }
    .cabecera-modal {
        background-color: #3b2a1a;
        color: #f4ecd8;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cerrar-modal {
        background: none;
        border: none;
        color: #f4ecd8;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
    }
    .cuerpo-modal {
        padding: 22px;
    }
    .pie-modal {
        padding: 14px 20px;
        background-color: #ebe0c5;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>

<div id="modalDetalle" class="fondo-modal" onclick="if(event.target === this) cerrarDetalle();">
    <div class="caja-modal">
        <div class="cabecera-modal">
            <h5 class="m-0 fw-bold">Ficha del Producto</h5>
            <button type="button" class="cerrar-modal" onclick="cerrarDetalle()" aria-label="Cerrar">&times;</button>
        </div>
        <div class="cuerpo-modal text-center">
            <span id="modalCategoria" class="badge-categoria mb-2"></span>
            <img id="modalImagen" src="" alt="Vista previa" class="img-fluid rounded-3 my-3 shadow-sm" style="max-height: 230px; width: 100%; object-fit: cover;">
            <h4 id="modalNombre" class="fw-bold"></h4>
            <p id="modalPrecio" class="precio my-2"></p>
            <p id="modalDescripcion" class="mb-2"></p>
            <p class="small fw-bold text-muted mb-0" id="modalStock"></p>
        </div>
        <div class="pie-modal">
            <button type="button" class="btn btn-secondary" onclick="cerrarDetalle()">Cerrar</button>
            <a href="contacto.php" id="btnPedirModal" class="btn-enviar text-decoration-none">Hacer Pedido</a>
        </div>
    </div>
</div>

<script>
    // Buscador instantáneo por nombre
    document.getElementById('buscadorCatalogo').addEventListener('input', function() {
        var texto = this.value.toLowerCase();
        var tarjetas = document.querySelectorAll('.item-producto');
        tarjetas.forEach(function(card) {
            var nombre = card.getAttribute('data-nombre');
            card.style.display = nombre.includes(texto) ? 'flex' : 'none';
        });
    });

    // Abrir y cerrar ventana de detalle
    function abrirDetalle(btn) {
        var nombre = btn.getAttribute('data-nombre');
        document.getElementById('modalNombre').textContent = nombre;
        document.getElementById('modalCategoria').textContent = btn.getAttribute('data-categoria');
        document.getElementById('modalPrecio').textContent = btn.getAttribute('data-precio');
        document.getElementById('modalDescripcion').textContent = btn.getAttribute('data-descripcion');
        document.getElementById('modalImagen').src = btn.getAttribute('data-imagen');
        document.getElementById('modalStock').textContent = 'Existencia en taller: ' + btn.getAttribute('data-stock') + ' unidades';
        document.getElementById('btnPedirModal').href = 'contacto.php?producto=' + encodeURIComponent(nombre);
        document.getElementById('modalDetalle').classList.add('abierto');
    }

    function cerrarDetalle() {
        document.getElementById('modalDetalle').classList.remove('abierto');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarDetalle();
    });
</script>

<?php include("includes/footer.php"); ?>