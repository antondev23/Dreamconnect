<?php
    require_once 'models/conexion.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $tipo_pqr = $_POST['tipo_pqr'];
        $mensaje = $_POST['mensaje'];

        $sql = "INSERT INTO pqr (email, tipo_solicitud, mensaje) VALUES (:email, :tipo_solicitud, :mensaje)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email, 'tipo_solicitud' => $tipo_pqr, 'mensaje' => $mensaje]);

        echo "Gracias por tu mensaje, lo procesaremos pronto.";
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navegación principal">
    <div class="container-fluid">
        <a class="navbar-brand read" href="index.php">
            <img src="img/logo.jpeg" alt="Logo DreamConnect" class="img-fluid rounded-circle img-logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" 
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link text-white read" href="index.php">Home</a>
                <a class="nav-link text-white read" href="quienesomos.php">Quienes somos</a>
                <a class="nav-link text-white active read" href="contacto.php">Contacto</a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid py-4 d-flex justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto shadow p-4 rounded bg-light">
        <form action="" method="POST" role="form" aria-label="Formulario de contacto">
            <h1 class="text-center read">Contacta con nosotros</h1>
            <div class="mb-3">
                <label for="email" class="form-label">Correo electronico</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" required>
            </div>
            <div class="mb-3">
                <label for="tipo_pqr" class="form-label">Tipo de Solicitud</label>
                <select name="tipo_pqr" id="tipo_pqr" class="form-select" required>
                    <option value="Queja">Queja</option>
                    <option value="Solicitud de información">Solicitud de información</option>
                    <option value="Solicitud de ayuda">Solicitud de ayuda</option>
                    <option value="Pregunta general">Pregunta general</option>
                </select>
            </div>
            <div class="mb-3">
                <textarea name="mensaje" class="form-control" id="exampleFormControlTextarea1" 
                          placeholder="Mensaje" rows="3" required aria-label="Mensaje"></textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="text-white" aria-label="Enviar mensaje">Enviar</button>
            </div>
        </form>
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
                <button class="text-white" onclick="accessibility.toggleInvert()">Blanco y negro</button>
                <button class="text-white" onclick="accessibility.toggleContrast()">Alto contraste</button>
                <button class="text-white" onclick="accessibility.reset()">Restablecer</button>
                <button class="text-white" onclick="accessibility.closeModal()">Cerrar</button>
            </div>
        </div>
<script src="accessibility.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
