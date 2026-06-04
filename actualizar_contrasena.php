<?php
require_once 'models/conexion.php';

$mensaje = "";
$email = $_GET['email'] ?? null;

if (!$email) {
    die("No se especificó el correo electrónico.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailPost = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['passwordConfirm'] ?? '';

    if ($password !== $passwordConfirm) {
        $mensaje = "<div class='alert alert-danger'>Las contraseñas no coinciden.</div>";
    } elseif (strlen($password) < 6) {
        $mensaje = "<div class='alert alert-danger'>La contraseña debe tener al menos 6 caracteres.</div>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $resultado = $stmt->execute([$hashedPassword, $emailPost]);

        if ($resultado) {
            $mensaje = "<div class='alert alert-success'>Contraseña actualizada correctamente. <a href='index.php'>Inicia sesión</a></div>";
        } else {
            $mensaje = "<div class='alert alert-danger'>Error al actualizar la contraseña. Inténtalo nuevamente.</div>";
        }
    }
}
?>

<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DreamConnect</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="./css/style.css">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark nav-index" aria-label="Navegación principal">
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
        <a class="nav-link active read" href="index.php">Home</a>
        <a class="nav-link active read" href="quienesomos.php">Quienes somos</a>
        <a class="nav-link active read" href="contacto.php">Contacto</a>
      </div>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h1 tabindex="0" class="text-center mt-5 read text">Recuperar contraseña</h1>
    </div>
  </div>
  <div class="row mt-3">
    <div class="col-md-6">
      <img src="img/img1.webp" alt="Imagen DreamConnect con personas con discapacidad felices" class="img-fluid w-100 h-auto readable" tabindex="0">
    </div>
    <div class="col-md-6 d-flex flex-column mt-2">
      <?php if ($mensaje) echo $mensaje; ?>
      <form id="formActualizar" method="POST" action="" role="form" aria-label="Formulario de recuperación de contraseña">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>" />
        
        <div class="mb-3">
          <label for="password" class="form-label">Nueva contraseña</label>
          <input type="password" id="password" name="password" class="form-control" required minlength="6" />
        </div>
        
        <div class="mb-3">
          <label for="passwordConfirm" class="form-label">Confirmar nueva contraseña</label>
          <input type="password" id="passwordConfirm" name="passwordConfirm" class="form-control" required minlength="6" />
        </div>

        <div id="errorJS" class="alert alert-danger d-none" role="alert"></div>
        
        <button type="submit" class="text-white" aria-label="Actualizar contraseña">Actualizar contraseña</button>
      </form>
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
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="main-speak.js"></script>
    <script src="accessibility.js"></script>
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

    <script>
    document.getElementById('formActualizar').addEventListener('submit', function(e) {
        const pass = document.getElementById('password').value;
        const passConfirm = document.getElementById('passwordConfirm').value;
        const errorDiv = document.getElementById('errorJS');
    
        if (pass !== passConfirm) {
            e.preventDefault();
            errorDiv.textContent = 'Las contraseñas no coinciden.';
            errorDiv.classList.remove('d-none');
        } else {
            errorDiv.classList.add('d-none');
        }
    });
    </script>
</body>
</html>
