<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiénes Somos - DreamConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg text-white navbar-dark" aria-label="Navegación principal">
    <div class="container-fluid">
        <a class="navbar-brand read" href="index.php">
            <img src="img/logo.jpeg" alt="Logo DreamConnect" class="img-fluid rounded-circle img-logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link text-white read" href="index.php">Home</a>
                <a class="nav-link text-white active read" href="quienesomos.php">Quienes somos</a>
                <a class="nav-link text-white read" href="contacto.php">Contacto</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5" role="main">
    <div class="row">
        <div class="col-12 col-md-8 col-lg-6 mx-auto">
            <h1 class="text-center read" id="quienesomos-title">¿Quiénes somos?</h1>
            <img src="img/imgQuienesSomos.png" alt="Ilustración de quienes somos" class="img-fluid w-50 h-auto rounded d-block mx-auto mt-4">
            <p class="mt-4 read">
                En <strong>DreamConnect</strong>, creemos que el talento no conoce barreras. Somos una red social diseñada especialmente para personas con discapacidad que desean compartir sus habilidades, conectar con oportunidades laborales y construir una comunidad basada en el respeto, la inclusión y el crecimiento personal y profesional.
            </p>
            <p class="read">
                Nuestro objetivo es brindar un espacio seguro y accesible donde cada usuario pueda mostrar lo que sabe hacer, ser descubierto por empresas, inversores o reclutadores, y encontrar inspiración en historias de superación y éxito.
            </p>
            <p class="read">
                DreamConnect nació con la misión de cerrar la brecha entre la capacidad y la oportunidad, dándole visibilidad a talentos que muchas veces son ignorados por la sociedad.
            </p>
            <p class="read">
                Juntos, construimos un futuro más inclusivo. ¡Únete a nosotros y conecta tus sueños!
            </p>
        </div>
        <div class="col-12 col-md-8 col-lg-6 w-100 mx-auto">
            <div class="accordion mt-4" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            Nuestra Misión
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample" role="region" aria-labelledby="headingOne">
                        <div class="accordion-body read">
                            En DreamConnect, nuestra misión es empoderar a las personas con discapacidad, brindándoles una plataforma para compartir su talento, construir redes profesionales y alcanzar sus metas personales y laborales.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Nuestra Visión
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample" role="region" aria-labelledby="headingTwo">
                        <div class="accordion-body read">
                            Soñamos con un mundo donde la diversidad sea celebrada y donde las oportunidades estén al alcance de todos, sin importar las limitaciones físicas, sensoriales o cognitivas.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Nuestros Valores
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample" role="region" aria-labelledby="headingThree">
                        <div class="accordion-body read">
                            <ul>
                                <li><strong>Inclusión:</strong> Todos tienen un espacio en DreamConnect.</li>
                                <li><strong>Igualdad:</strong> Cada usuario tiene el mismo valor y potencial.</li>
                                <li><strong>Empatía:</strong> Escuchamos y apoyamos a nuestra comunidad.</li>
                                <li><strong>Accesibilidad:</strong> Trabajamos constantemente para eliminar barreras digitales.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Nuestro Equipo
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample" role="region" aria-labelledby="headingFour">
                        <div class="accordion-body read">
                            Somos un equipo multidisciplinario de desarrolladores, diseñadores, psicólogos, trabajadores sociales y personas con discapacidad que han unido fuerzas para crear esta red desde la experiencia y el compromiso.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="container mt-5" role="region" aria-labelledby="testimonios-heading">
        <h2 class="text-center mb-4 read" id="testimonios-heading">Testimonios</h2>
        <div class="row justify-content-center">
            <!-- Testimonio 1 -->
            <div class="col-md-3 mb-4">
                <div class="card text-center shadow" role="article">
                    <div class="card-body">
                        <img src="img/testimonio1.png" class="rounded-circle mb-3" alt="Testimonio de María G." width="100" height="100">
                        <p class="card-text">“Gracias a DreamConnect, me contactó una empresa de diseño gráfico interesada en mi portafolio. Hoy trabajo desde casa y me siento valorado.”</p>
                        <h6 class="card-subtitle text-muted">María G. - Usuaria desde 2024</h6>
                    </div>
                </div>
            </div>
            <!-- Testimonio 2 -->
            <div class="col-md-3 mb-4">
                <div class="card text-center shadow" role="article">
                    <div class="card-body">
                        <img src="img/testimonio2.png" class="rounded-circle mb-3" alt="Testimonio de Carlos M." width="100" height="100">
                        <p class="card-text">“Nunca imaginé encontrar una red social que se enfocara en nosotros. Aquí me siento escuchado y apoyado.”</p>
                        <h6 class="card-subtitle text-muted">Carlos M. - Usuario desde 2025</h6>
                    </div>
                </div>
            </div>
            <!-- Testimonio 3 -->
            <div class="col-md-3 mb-4">
                <div class="card text-center shadow" role="article">
                    <div class="card-body">
                        <img src="img/testimonio3.png" class="rounded-circle mb-3" alt="Testimonio de Lucía T." width="100" height="100">
                        <p class="card-text">“He podido compartir mi música y ganar seguidores que aprecian mi arte sin juzgarme por mi condición.”</p>
                        <h6 class="card-subtitle text-muted">Lucía T. - Usuaria desde 2024</h6>
                    </div>
                </div>
            </div>
            <!-- Testimonio 4 -->
            <div class="col-md-3 mb-4">
                <div class="card text-center shadow" role="article">
                    <div class="card-body">
                        <img src="img/testimonio4.png" class="rounded-circle mb-3" alt="Testimonio de Andrés F." width="100" height="100">
                        <p class="card-text">“DreamConnect me dio la confianza para mostrar mis habilidades. Hoy colaboro con un grupo de artistas digitales inclusivos.”</p>
                        <h6 class="card-subtitle text-muted">Andrés F. - Usuario desde 2025</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
</div>


<footer class="text-white mt-5 py-4" role="contentinfo" aria-label="Pie de página de DreamConnect">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold" id="footer-brand">DreamConnect</h5>
                <p class="mb-0">Conectando talento con oportunidades.</p>
            </div>
            <div class="col-md-4 mb-3" role="navigation" aria-labelledby="footer-links-heading">
                <h5 class="fw-bold" id="footer-links-heading">Enlaces útiles</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white text-decoration-none">Inicio</a></li>
                    <li><a href="quienesomos.php" class="text-white text-decoration-none">Quiénes Somos</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Contacto</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3" role="navigation" aria-labelledby="footer-follow-heading">
                <h5 class="fw-bold" id="footer-follow-heading">Síguenos</h5>
                <a href="#" class="text-white me-2 text-decoration-none">Facebook</a>
                <a href="#" class="text-white me-2 text-decoration-none">Twitter</a>
                <a href="#" class="text-white text-decoration-none">Instagram</a>
            </div>
        </div>
        <hr class="border-light">
        <p class="mb-0">&copy; 2025 DreamConnect. Todos los derechos reservados.</p>
    </div>
</footer>

<button id="accessibility-btn" aria-label="Abrir menú de accesibilidad">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 16 16"><path fill="#fff" d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0m0 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1m3.974 4.342a.5.5 0 0 1-.233.596l-.083.036L9 6.86v2.559l.974 2.923a.5.5 0 0 1-.233.596l-.083.036a.5.5 0 0 1-.596-.233l-.036-.083l-1-3L8 9.5l-.026.158l-1 3a.5.5 0 0 1-.97-.228l.022-.088L7 9.416V6.86l-2.658-.886a.5.5 0 0 1 .228-.97l.088.022L7.583 6h.833l2.926-.974a.5.5 0 0 1 .632.316M8 3a1 1 0 1 1 0 2a1 1 0 0 1 0-2"/></svg>
            </button>

            <!-- Modal de accesibilidad -->
            <div id="accessibility-modal" aria-hidden="true">
            <div class="modal-content">
                <h2 class="text">Opciones de accesibilidad</h2>
                <button class="text-white" onclick="accessibility.increaseFont()">Aumentar letra</button>
                <button class="text-white" onclick="accessibility.decreaseFont()">Disminuir letra</button>
                <button class="text-white" onclick="accessibility.toggleGrayscale()">Escala de grises</button>
                <button class="text-white" onclick="accessibility.toggleInvert()">Invertir</button>
                <button class="text-white" onclick="accessibility.reset()">Restablecer</button>
                <button class="text-white" onclick="accessibility.closeModal()">Cerrar</button>
            </div>
        </div>
<script src="accessibility.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
