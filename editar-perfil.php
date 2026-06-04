<?php
require_once 'models/conexion.php';

session_start();
$userId = $_SESSION['usuario_id'];

$query = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$query->bindParam(':id', $userId, PDO::PARAM_INT);
$query->execute();
$user = $query->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $nombre = $user['nombre'];
    $apellido = $user['apellido'];
    $sexo = $user['sexo'];
    $username = $user['username'];
    $email = $user['email'];
    $skills = isset($user['skills']) ? explode(',', $user['skills']) : [];
    $portfolio = $user['portfolio'] ?? '';
    $accessibility = isset($user['accessibility']) ? explode(',', $user['accessibility']) : [];
    $location = $user['location'];
} else {
    // Handle user not found
    echo "User not found.";
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevoNombre = $_POST['nombre'];
    $nuevoApellido = $_POST['apellido'];
    $nuevoSexo = $_POST['sexo'];
    $nuevoUsername = $_POST['username'];
    $nuevoEmail = $_POST['email'];
    $nuevoPortfolio = $_POST['portfolio'];
    $nuevaLocation = $_POST['location'];

    // Solo actualizamos la contraseña si el campo fue llenado
    if (!empty($_POST['password'])) {
        $nuevoPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nombre = :nombre, apellido = :apellido, sexo = :sexo,
                username = :username, email = :email, password = :password,
                portfolio_link = :portfolio, location = :location WHERE id = :id";
    } else {
        $sql = "UPDATE users SET nombre = :nombre, apellido = :apellido, sexo = :sexo,
                username = :username, email = :email,
                portfolio_link = :portfolio, location = :location WHERE id = :id";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nombre', $nuevoNombre);
    $stmt->bindParam(':apellido', $nuevoApellido);
    $stmt->bindParam(':sexo', $nuevoSexo);
    $stmt->bindParam(':username', $nuevoUsername);
    $stmt->bindParam(':email', $nuevoEmail);
    $stmt->bindParam(':portfolio', $nuevoPortfolio);
    $stmt->bindParam(':location', $nuevaLocation);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

    if (!empty($_POST['password'])) {
        $stmt->bindParam(':password', $nuevoPassword);
    }

    if ($stmt->execute()) {
        // Puedes redirigir o mostrar un mensaje
        echo "<script>alert('Cambios guardados exitosamente.'); window.location='perfil.php';</script>";
        exit;
    } else {
        echo "<script>alert('Hubo un error al guardar los cambios.');</script>";
    }
}




?>

<!-- en esta pagina de perfil tenemos un formulario sencillo  -->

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

<div class="container-fluid d-flex justify-content-center">
    <div class="row w-100 d-flex justify-content-center"> 
        <div class="col-md-12 d-flex justify-content-center"> 
            <div class="card mt-5" style="width: 800px;" role="region" aria-label="Formulario de configuración de usuario">
                <div class="card-body">
                    <a href="config-user.php" class="text-decoration-none text" aria-label="Regresar a la página de configuración">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Icono de regresar" aria-hidden="true">
                            <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
                        </svg>
                        Regresar
                    </a>
                    <h5 class="card-title text-center">Configuracion</h5>
                    <form class="w-50 m-auto align-items-center" id="registrationForm" method="POST" action="" aria-label="Formulario de configuración de usuario">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" aria-describedby="emailHelp" value="<?php echo $nombre ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" aria-describedby="emailHelp" value="<?php echo $apellido ?>" required>
                        </div>
                        <div class="mb-3" role="radiogroup" aria-labelledby="sexoLabel">
                            <label class="form-label" id="sexoLabel">Sexo</label><br>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="sexo" value="hombre" id="hombre" <?php echo ($sexo == 'hombre') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="hombre">Hombre</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="sexo" value="mujer" id="mujer" <?php echo ($sexo == 'mujer') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="mujer">Mujer</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" name="sexo" value="otro" id="otro" <?php echo ($sexo == 'otro') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="otro">Otro</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Nombre de usuario</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Elige un nombre de usuario" aria-describedby="emailHelp" value="<?php echo $username ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Correo electrónico" aria-describedby="emailHelp" value="<?php echo $email ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" >
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Repetir contraseña</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repite la contraseña"  autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label for="portfolio" class="form-label">Enlace a portafolio (opcional)</label>
                            <input type="text" class="form-control" id="portfolio" name="portfolio" placeholder="URL de tu trabajo (video, sitio web, etc.)">
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">Ubicación (opcional)</label>
                            <input type="text" class="form-control" id="location" name="location" placeholder="Ciudad o región">
                        </div>
                        <button type="submit" class="mt-3 text-center text-white" aria-label="Guardar cambios">Guardar cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password !== confirmPassword) {
      e.preventDefault();
      alert('Las contraseñas no coinciden.');
      return;
    }
    });
</script>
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