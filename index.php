    <?php
    require_once 'models/conexion.php';
    require_once 'variablesAdmin.php';
    session_start();
    $mensajeRegistro = '';

    if (isset($_SESSION['registro_exitoso'])) {
        $mensajeRegistro = $_SESSION['registro_exitoso'];
        unset($_SESSION['registro_exitoso']); 
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            session_start();
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_username'] = $usuario['username'];

            if($usuario['email'] == $usuarioAdmin){
                $_SESSION['admin'] = true;
                header('Location: admin.php');
                exit();
            }
            
            header('Location: home.php');
            exit();
        } else {
            echo "Usuario o contraseña incorrectos";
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
    <?php if (!empty($mensajeRegistro)): ?>
        <div class="alert alert-success text-center" role="alert">
            <?php echo htmlspecialchars($mensajeRegistro); ?>
        </div>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-dark nav-index" role="navigation" aria-label="Navegación principal">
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

    <div class="container" role="main">
        <div class="row">
            <div class="col-md-12">
                <h1 tabindex="0" class="text-center mt-5 read text">Bienvenido a DreamConnect</h1>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <img src="img/img1.webp" alt="Imagen DreamConnect con personas con discapacidad felices" class="img-fluid w-100 h-auto readable" tabindex="0">
            </div>
            <div class="col-md-6 d-flex flex-column mt-2">
                <form class="w-50 m-auto align-items-center" method="POST" action="" role="form" aria-label="Iniciar sesión">
                    <div class="mb-3">
                        <input type="email" class="form-control read" name="email" placeholder="Correo electrónico" required aria-label="Correo electrónico">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" placeholder="Contraseña" class="form-control read" required aria-label="Contraseña">
                    </div>
                    <button type="submit" class="text-white mt-3 read" aria-label="Iniciar sesión">Iniciar sesión</button>
                    <hr>
                </form>
                <div class="d-flex align-items-center flex-column mb-3">
                    <a href="resetPass.php" class="text-decoration-none text" aria-label="Restablecer contraseña">¿Has olvidado la contraseña?</a>
                    <button class="text-white" aria-label="Registrarse">
                        <a class="text-decoration-none text-white" href="registrar.php">¿Nuevo aquí? Regístrate!</a>
                    </button>
                </div>
            </div>
        </div>
    </div>
        <!-- Botón flotante -->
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
    <script src="accessibility.js"></script>

    </body>
    </html>