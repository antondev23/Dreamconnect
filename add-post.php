<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}
require_once 'funciones.php';
require_once 'models/conexion.php';
require_once 'models/cloudinary_config.php'; // Configuración de Cloudinary
require_once 'models/tinypng_config.php'; // Configuración de TinyPNG

use Cloudinary\Api\Upload\UploadApi;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar si se subió una imagen
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        header('Location: add-post.php?error=no_imagen');
        exit();
    }

    $imagen = $_FILES['imagen'];

    // Verificar el tamaño del archivo (máximo 2MB)
    if ($imagen['size'] > 2 * 1024 * 1024) {
        header('Location: add-post.php?error=tamano_excedido');
        exit();
    }

    // Verificar el tipo de archivo
    $imagenTipo = mime_content_type($imagen['tmp_name']);
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];
    if (!in_array($imagenTipo, $allowedTypes)) {
        header('Location: add-post.php?error=formato_invalido');
        exit();
    }

    // Obtener y sanitizar la descripción
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
    if (empty($descripcion)) {
        header('Location: add-post.php?error=descripcion_vacia');
        exit();
    }
    $descripcion = htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'); // Sanitizar para evitar XSS

    try {
        // Comprimir la imagen con TinyPNG
        $source = \Tinify\fromFile($imagen['tmp_name']); // Corrección: Usar \Tinify\fromFile()
        $compressedImagePath = sys_get_temp_dir() . '/compressed_' . uniqid() . '.' . pathinfo($imagen['name'], PATHINFO_EXTENSION);
        $source->toFile($compressedImagePath);

        // Subir la imagen comprimida a Cloudinary
        $uploadApi = new UploadApi();
        $result = $uploadApi->upload($compressedImagePath, [
            'folder' => 'dreamconnect/posts/', // Carpeta en Cloudinary para publicaciones
            'public_id' => 'post_' . uniqid(), // Nombre único para la imagen
            'overwrite' => true, // Sobrescribir si ya existe
            'resource_type' => 'image',
            'transformation' => ['width' => 800, 'height' => 800, 'crop' => 'limit'] // Redimensionar imagen
        ]);

        // Eliminar el archivo temporal
        unlink($compressedImagePath);

        // Obtener el URL público de la imagen
        $imageUrl = $result['secure_url'];

        // Insertar la publicación en la base de datos
        $sql = "INSERT INTO posts (user_id, content, image_url, created_at) VALUES (:usuario_id, :descripcion, :imagen, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $_SESSION['usuario_id'],
            'descripcion' => $descripcion,
            'imagen' => $imageUrl
        ]);

        header('Location: home.php?success=post_creado');
        exit();
    } catch (\Tinify\Exception $e) {
        header('Location: add-post.php?error=error_tinypng&message=' . urlencode($e->getMessage()));
        exit();
    } catch (Exception $e) {
        header('Location: add-post.php?error=error_subida&message=' . urlencode($e->getMessage()));
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - Añadir Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg justify-content-center navbar-dark" aria-label="Menú de navegación">
  <div class="container-fluid justify-content-center">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegación">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav text-center"> 
        <li class="nav-item my-2"> 
          <a href="perfil.php" class="nav-link d-flex align-items-center text-white" aria-label="Ir a mi perfil">
            <?php
            $imagen = getImagen($pdo);
            if ($imagen) {
                echo "<img id='perfil-img' src='{$imagen}' alt='Imagen del perfil' class='img-fluid rounded-circle'>";
            } else {
                echo "<img src='https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg' alt='Imagen del perfil por defecto' class='img-fluid w-25 rounded-circle'>";
            }
            ?>
            Mi Perfil
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="container d-flex justify-content-center">
    <div class="card mt-5" role="region" aria-label="Formulario para añadir un post">
      <div class="card-body">
        <h5 class="card-title text-center text" tabindex="0">Añadir Post</h5>
        <!-- Mostrar mensajes de éxito o error -->
        <?php
        if (isset($_GET['error'])) {
            if ($_GET['error'] == 'no_imagen') {
                echo "<div class='alert alert-danger' role='alert'>No se seleccionó ninguna imagen.</div>";
            } elseif ($_GET['error'] == 'tamano_excedido') {
                echo "<div class='alert alert-danger' role='alert'>La imagen es demasiado grande (máximo 2MB).</div>";
            } elseif ($_GET['error'] == 'formato_invalido') {
                echo "<div class='alert alert-danger' role='alert'>Formato de imagen no permitido. Usa JPG, PNG o GIF.</div>";
            } elseif ($_GET['error'] == 'descripcion_vacia') {
                echo "<div class='alert alert-danger' role='alert'>La descripción no puede estar vacía.</div>";
            } elseif ($_GET['error'] == 'error_tinypng') {
                $message = isset($_GET['message']) ? urldecode($_GET['message']) : 'Error desconocido';
                echo "<div class='alert alert-danger' role='alert'>Error al comprimir la imagen con TinyPNG: $message</div>";
            } elseif ($_GET['error'] == 'error_subida') {
                $message = isset($_GET['message']) ? urldecode($_GET['message']) : 'Error desconocido';
                echo "<div class='alert alert-danger' role='alert'>Error al subir la imagen a Cloudinary: $message</div>";
            }
        }
        ?>
        <button class="mb-3" aria-label="Volver a la página de inicio">
          <a href="home.php" class="text-decoration-none text-white">Volver</a>
        </button>
        <form id="registrationForm" method="POST" action="" enctype="multipart/form-data" role="form" aria-label="Formulario de añadir post">
          <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Descripción" aria-describedby="descripcionHelp" required></textarea>
          </div>
          <div class="mb-3">
            <label for="imagen" class="form-label">Imagen</label>
            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required aria-label="Seleccionar imagen">
          </div>
          <button type="submit" class="text-white" aria-label="Añadir Post">Añadir Post</button>
        </form>
      </div>
    </div>
  </div>
</div>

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