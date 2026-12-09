<?php
$titulo_pagina = "Contacto y Pedidos";
include("includes/header.php");
$producto_seleccionado = isset($_GET['producto']) ? htmlspecialchars($_GET['producto'], ENT_QUOTES, 'UTF-8') : '';
?>

<main>
    <section class="banner-interno text-center">
        <div class="container">
            <h2 class="display-5 fw-bold text-white">Contacto y Pedidos al Taller</h2>
            <p class="lead text-white-50 mb-0">Cotiza tu sombrero a la medida o solicita paquetes para eventos.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="tarjeta text-start h-100">
                    <h4 class="fw-bold mb-3">Información del Taller</h4>
                    <p>Atendemos directamente desde Tlapehuala, Guerrero, con envíos seguros a todo el país.</p>
                    <hr>
                    <p class="mb-2"><strong>Dirección:</strong><br>Col. Centro, Tlapehuala, Guerrero, C.P. 40600.</p>
                    <p class="mb-2"><strong>Horario de Atención:</strong><br>Lunes a Sábado: 9:00 a.m. – 6:00 p.m.</p>
                    <p class="mb-2"><strong>Guía de Tallas:</strong><br>Mide el contorno de tu cabeza en centímetros (55 cm a 61 cm) para enviarte la horma exacta.</p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="tarjeta text-start">
                    <h4 class="fw-bold mb-3">Enviar Solicitud por WhatsApp</h4>
                    <form id="formContacto">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombreCliente" class="form-label fw-bold">Tu Nombre</label>
                                <input type="text" class="form-control" id="nombreCliente" placeholder="Ej. Carlos Mendoza" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefonoCliente" class="form-label fw-bold">Tu Teléfono o WhatsApp</label>
                                <input type="tel" class="form-control" id="telefonoCliente" placeholder="Ej. 767 100 0000" required>
                            </div>
                            <div class="col-md-8">
                                <label for="modeloInteres" class="form-label fw-bold">Modelo de Interés</label>
                                <input type="text" class="form-control" id="modeloInteres" value="<?php echo $producto_seleccionado; ?>" placeholder="Ej. Sombrero Calentano de Palma Fina" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tallaCantidad" class="form-label fw-bold">Talla / Cantidad</label>
                                <input type="text" class="form-control" id="tallaCantidad" placeholder="Ej. Talla 58 / 1 pza" required>
                            </div>
                            <div class="col-12">
                                <label for="comentariosPedido" class="form-label fw-bold">Comentarios o Ciudad de Envío</label>
                                <textarea class="form-control" id="comentariosPedido" rows="3" placeholder="Escribe detalles adicionales de tu pedido..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-enviar w-100">Enviar Pedido a WhatsApp</button>
                            </div>
                        </div>

                        <div id="alertaContacto" class="alert alert-success mt-3 d-none" role="alert">
                            ¡Solicitud enviada! Se abrirá WhatsApp para completar tu pedido.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    document.getElementById('formContacto').addEventListener('submit', function(e) {
        e.preventDefault();

        // NÚMERO DE PRUEBA (52 + 1 + 10 dígitos). 
        var telefonoTaller = "5217670000000";

        var nombre = document.getElementById('nombreCliente').value.trim();
        var telefono = document.getElementById('telefonoCliente').value.trim();
        var modelo = document.getElementById('modeloInteres').value.trim();
        var talla = document.getElementById('tallaCantidad').value.trim();
        var comentarios = document.getElementById('comentariosPedido').value.trim();

        var mensaje = "Hola Sombrerería Pol-Mar, quiero hacer un pedido:\n"
                    + "• *Cliente:* " + nombre + "\n"
                    + "• *Teléfono:* " + telefono + "\n"
                    + "• *Modelo:* " + modelo + "\n"
                    + "• *Talla / Cantidad:* " + talla + "\n"
                    + "• *Detalles:* " + comentarios;

        var urlWhatsApp = "https://wa.me/" + telefonoTaller + "?text=" + encodeURIComponent(mensaje);

        document.getElementById('alertaContacto').classList.remove('d-none');
        window.open(urlWhatsApp, '_blank');
    });
</script>

<?php include("includes/footer.php"); ?>