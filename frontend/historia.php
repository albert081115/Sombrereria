<?php
$titulo_pagina = "Historia del Taller";
include("includes/header.php");
?>

<main>
    <section class="banner-interno text-center">
        <div class="container">
            <h2 class="display-5 fw-bold text-white">Nuestra Historia y Proceso</h2>
            <p class="lead text-white-50 mb-0">El orgullo sombrerero de Tlapehuala, cuna del sombrero calentano.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <img src="assets/img/1ra_presentacion.jpg" alt="Taller familiar Pol-Mar" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <span class="badge-categoria mb-2">Raíces Calentanas</span>
                <h3 class="fw-bold mb-3">Tradición y Precisión en Cada Pieza</h3>
                <p>
                    En <strong>Sombrerería Pol-Mar</strong> combinamos la experiencia del oficio familiar en Tlapehuala, Guerrero, con técnicas de confección de alta precisión para lograr sombreros ligeros, resistentes y bien formados.
                </p>
                <p>
                    Trabajamos desde palma clásica para el campo hasta <strong>palma delgadita cosida a máquina</strong>, cuya puntada fina logra un acabado tan limpio y cerrado que luce como tejido a mano, complementado con prensado en horma y detalles finales hechos a mano.
                </p>
            </div>
        </div>

        <div class="text-center mb-4 pt-3">
            <h3 class="fw-bold">Proceso de Elaboración en el Taller</h3>
            <p>Así fabricamos cada sombrero paso a paso:</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="tarjeta h-100">
                    <span class="numero-paso">01</span>
                    <h5 class="fw-bold mt-3">Selección de Palma</h5>
                    <p class="small">Se clasifica la palma natural según el grosor requerido, desde palma gruesa hasta palma delgadita fina.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tarjeta h-100">
                    <span class="numero-paso">02</span>
                    <h5 class="fw-bold mt-3">Costura a Máquina</h5>
                    <p class="small">Se cose en espiral con puntada cerrada y uniforme para dar firmeza y un acabado fino.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tarjeta h-100">
                    <span class="numero-paso">03</span>
                    <h5 class="fw-bold mt-3">Prensado y Horma</h5>
                    <p class="small">Con vapor y prensas del taller se moldea la silueta exacta de copa y ala.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="tarjeta h-100">
                    <span class="numero-paso">04</span>
                    <h5 class="fw-bold mt-3">Detallado a Mano</h5>
                    <p class="small">Se colocan a mano los ribetes, toquillas, barbiquejos y el acabado final de cada pieza.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>