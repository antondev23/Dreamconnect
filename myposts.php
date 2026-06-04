<?php
    session_start();
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: index.php');
        exit();
    }

    require_once 'models/conexion.php';
    require_once 'funciones.php';



    $post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : null;
    if (!$post_id) {
        echo "Error: No se especificó un post.";
        exit;
    }
    
    function getPost($pdo, $post_id) {
        $sql = "SELECT * FROM posts WHERE id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':post_id' => $post_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $post = getPost($pdo, $post_id);
    if (!$post) {
        echo "Error: No se encontró el post.";
        exit;
    }  
    $imagen = $post['image_url'];
    $usuario_id = $post['user_id'];
    $content = $post['content'];
    $created_at = $post['created_at']; 
    $likesCount = getLikesCount($pdo, $post_id);
    $commentsCount = getComments($pdo, $post_id)? getComments($pdo, $post_id) : 0;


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
                    <a href="perfil.php" class="text-decoration-none text" aria-label="Regresar a la página de inicio">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
                        </svg>
                        Regresar
                    </a>
                </div>

                <!-- Card del perfil -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- Contenido del post -->
                        <div class="text-center mb-4">
                            <?php if ($imagen): ?>
                                <img src="<?= htmlspecialchars($imagen) ?>" class="img-fluid rounded mb-3" alt="Imagen del post">
                            <?php endif; ?>
                            <p class="fs-5"><?= nl2br(htmlspecialchars($content)) ?></p>
                            <p class="text-muted small">el <?= date('d/m/Y H:i', strtotime($created_at)) ?></p>
                            <p class="mb-1"><strong><?= $likesCount ?></strong> Me gusta • <strong><?= $commentsCount ?></strong> Comentarios</p>

                            <?php if ($_SESSION['usuario_id'] === $usuario_id): ?>
                                <form method="POST" action="borrar_post.php" onsubmit="return confirm('¿Seguro que deseas borrar este post?');">
                                    <input type="hidden" name="post_id" value="<?= $post_id ?>">
                                    <button type="submit" class="btn btn-danger">🗑️ Eliminar Post</button>
                                </form>
                            <?php endif; ?>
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