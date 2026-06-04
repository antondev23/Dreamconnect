    <?php
    session_start();
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php');
        exit();
    }

    require_once 'models/conexion.php';
    require_once 'models/cloudinary_config.php';
    require_once 'models/tinypng_config.php';
    require_once 'funciones.php';


    use Cloudinary\Api\Upload\UploadApi;



    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['imagen'])) {
        $imagen = $_FILES['imagen'];

        if ($imagen['error'] !== UPLOAD_ERR_OK) {
            header('Location: perfil.php?error=no_imagen');
            exit();
        }

        if ($imagen['size'] > 2 * 1024 * 1024) {
            header('Location: perfil.php?error=tamano_excedido');
            exit();
        }
        $imagenTipo = mime_content_type($imagen['tmp_name']);
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];
        if (!in_array($imagenTipo, $allowedTypes)) {
            header('Location: perfil.php?error=formato_invalido');
            exit();
        }

        try {
            $source = \Tinify\fromFile($imagen['tmp_name']);
            $compressedImagePath = sys_get_temp_dir() . '/compressed_' . uniqid() . '.' . pathinfo($imagen['name'], PATHINFO_EXTENSION);
            $source->toFile($compressedImagePath);

            $uploadApi = new UploadApi();
            $result = $uploadApi->upload($compressedImagePath, [
                'folder' => 'dreamconnect/profile_images/',
                'public_id' => 'user_' . $_SESSION['usuario_id'],
                'overwrite' => true,
                'resource_type' => 'image',
                'transformation' => ['width' => 800, 'height' => 800, 'crop' => 'limit']
            ]);
            unlink($compressedImagePath);

            $imageUrl = $result['secure_url'];

            $sql = "UPDATE users SET profile_image = :imagen WHERE id = :usuario_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'imagen' => $imageUrl,
                'usuario_id' => $_SESSION['usuario_id']
            ]);

            header('Location: perfil.php?success=imagen_actualizada');
            exit();
        } catch (Exception $e) {
            header('Location: perfil.php?error=error_subida');
            exit();
        }
    }


    ?>

    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DreamConnect - Perfil</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="./css/style.css">
    </head>
    <body>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Botón de regresar -->
                <div class="mb-4">
                    <a href="home.php" class="text-decoration-none text" aria-label="Regresar a la página de inicio">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
                        </svg>
                        Regresar
                    </a>
                </div>

                <!-- Card del perfil -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- Configuración -->
                        <div class="d-flex justify-content-end mb-3">
                            <a href="config-user.php" aria-label="Configuración de usuario">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" aria-hidden="true">
                                    <g fill="none" stroke-linejoin="round" stroke-width="4">
                                        <path fill="#241C7E" stroke="#000" d="M24 4L18 10H10V18L4 24L10 30V38H18L24 44L30 38H38V30L44 24L38 18V10H30L24 4Z"/>
                                        <path fill="#241C7E" stroke="#fff" d="M24 30C27.3137 30 30 27.3137 30 24C30 20.6863 27.3137 18 24 18C20.6863 18 18 20.6863 18 24C18 27.3137 20.6863 30 24 30Z"/>
                                    </g>
                                </svg>
                            </a>
                        </div>

                        <!-- Alertas -->
                        <?php
                        if (isset($_GET['success']) && $_GET['success'] == 'imagen_actualizada') {
                            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    Imagen de perfil actualizada correctamente.
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
                        }
                        if (isset($_GET['msg'])) {
                            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    " . $_GET['msg'] . "
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
                        }
                        if (isset($_GET['error'])) {
                            $errorMessage = '';
                            switch ($_GET['error']) {
                                case 'no_imagen':
                                    $errorMessage = 'No se seleccionó ninguna imagen.';
                                    break;
                                case 'tamano_excedido':
                                    $errorMessage = 'La imagen es demasiado grande (máximo 2MB).';
                                    break;
                                case 'formato_invalido':
                                    $errorMessage = 'Formato de imagen no permitido. Usa JPG, PNG o GIF.';
                                    break;
                                case 'error_subida':
                                    $errorMessage = 'Error al subir la imagen a Cloudinary.';
                                    break;
                            }
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    $errorMessage
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
                        }
                        ?>

                        <!-- Perfil -->
                        <div class="text-center mb-4">
                            <div class="profile-image-container mx-auto" data-bs-toggle="modal" data-bs-target="#exampleModal" role="button" tabindex="0" aria-label="Cambiar imagen de perfil">
                                <img src="<?php echo getImagen($pdo); ?>" class="profile-image rounded-circle" alt="Imagen de perfil">
                            </div>
                            <h3 class="mt-3"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h3>
                            <p class="text-muted">@<?php echo htmlspecialchars($_SESSION['usuario_username']); ?></p>
                            <h5 class="text-center">Habilidades</h5>
                            <div role="region" aria-label="Listado de habilidades">
                                <?php
                                $skills = getSkills($pdo);
                                if ($skills) {
                                    foreach ($skills as $skill) {
                                        echo "<li class='list-group-item'> <p class='text-muted mb-0 skills'>" . htmlspecialchars($skill['skill_name']) . "</p></li>";
                                    }
                                } else {
                                    echo "<p class='text-muted'>No tienes habilidades.</p>";
                                }
                                ?>
                            </div>
                            <div class="row mt-3">
                                <div class="col-4" aria-label="Seguidores: <?php echo countFollowers($pdo, $_SESSION['usuario_id']); ?>">
                                    <h4><?php echo countFollowers($pdo, $_SESSION['usuario_id']); ?></h4>
                                    <h6>Seguidores</h6>
                                </div>
                                <div class="col-4" aria-label="Posts: <?php echo countPostsPerfil($pdo, $_SESSION['usuario_id']); ?>">
                                    <h4><?php echo countPostsPerfil($pdo, $_SESSION['usuario_id']); ?></h4>
                                    <h6>Posts</h6>
                                </div>
                                <div class="col-4" aria-label="Seguidos: <?php echo countFollowing($pdo, $_SESSION['usuario_id']); ?>">
                                    <h4><?php echo countFollowing($pdo, $_SESSION['usuario_id']); ?></h4>
                                    <h6>Seguidos</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Modal para cambiar imagen -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Cambiar imagen de perfil</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <form action="" method="POST" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required aria-label="Selecciona imagen de perfil">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de posts -->
                        <h4 class="mb-4 text-center">Mis publicaciones</h4>
                        <div role="region" aria-label="Sección de publicaciones">
                            <?php getPostsPerfil($pdo); ?>
                        </div>
                    </div>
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
                    <button class="text-white" onclick="accessibility.toggleInvert()">Invertir</button>
                    <button class="text-white" onclick="accessibility.reset()">Restablecer</button>
                    <button class="text-white" onclick="accessibility.closeModal()">Cerrar</button>
                </div>
            </div>
    <script src="accessibility.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>