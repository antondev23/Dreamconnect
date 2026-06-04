<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'models/conexion.php';
require_once 'funciones.php';


// Procesar el like si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id'])) {
    saveLike($pdo, $_POST['like_post_id']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Guardar comentario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'], $_POST['post_id'])) {
    saveComentario($pdo, $_POST['comentario'], $_POST['post_id']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['buscar'])) {
    $termino = trim($_GET['buscar']);
    $resultados = buscarUsuarios($pdo, $termino);

    
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg justify-content-center navbar-dark" aria-label="Menú de navegación principal">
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
                echo "<img id='perfil-img' src='{$imagen}' alt='' aria-hidden='true' class='img-fluid rounded-circle'>";
            } else {
                echo "<img src='https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg' alt='' aria-hidden='true' class='img-fluid w-25 rounded-circle'>";
            }
            ?>
            Mi Perfil
          </a>
        </li>
        <li class="nav-item mt-4">
          <a href="chats.php" class="nav-link d-flex align-items-center text-white" aria-label="Ir a chats">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Icono de chats" aria-hidden="true">
              <path fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.9 9.9 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8"/>
            </svg>
            Chats
          </a>
        </li>
        <li class="nav-item mt-3"> 
          <form class="d-flex justify-content-center" role="search" method="GET" action="" aria-label="Buscar usuario">
            <input type="text" name="buscar" placeholder="Buscar usuario..." class="form-control" aria-label="Buscar usuario" />
            <button type="submit" class="bg-white text-dark mt-2 text" aria-label="Buscar">Buscar</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>




<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="resultSearch" role="region" aria-label="Resultados de búsqueda">
                <?php
                if (isset($_GET['buscar']) && $_GET['buscar'] !== '') {
                    $resultados = buscarUsuarios($pdo, $_GET['buscar']);
                    if ($resultados) {
                        echo "<h2 class='text-center'>Resultados para <strong>" . htmlspecialchars($_GET['buscar']) . "</strong></h2>";
                        foreach ($resultados as $resultado) {
                            echo "<div class='card mb-4'>";
                            echo "<div class='card-body'>";
                            echo "<h5 class='card-title'>" . $resultado['nombre'] . " " . $resultado['apellido'] . "</h5>";
                            echo "<a href='friends.php?friend_id=" . $resultado['id'] . "' aria-label='Ver perfil de " . htmlspecialchars($resultado['nombre'] . " " . $resultado['apellido']) . "'><img id='perfil-img' src='" . getFriendProfileImage($pdo, $resultado['id']) . "' class=' img-fluid rounded-circle' alt='Perfil de " . $resultado['nombre'] . "'></a>";
                            echo "<p class='card-text'>" . $resultado['username'] . "</p>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<h2 class='text-center'>No se encontraron usuarios con ese nombre.</h2>";
                    }
                }
                ?>
            </div>
            <h2 class="text me-3 text-center" tabindex="0">Bienvenido <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h2>
            <div class="d-flex justify-content-center mb-4 align-items-center">
                <h1 class="text me-3" tabindex="0">¿Qué estás pensando? 😉</h1>
                <a href="add-post.php" aria-label="Crear un nuevo post">
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" role="img" aria-label="Añadir post">
                        <path fill="#241C7E" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10s10-4.477 10-10S17.523 2 12 2m5 11h-4v4h-2v-4H7v-2h4V7h2v4h4z"/>
                    </svg>
                </a>
            </div>
            <?php if (isset($_GET['success']) && $_GET['success'] == 'post_creado') : ?>
                <div class="alert alert-success" role="alert">Publicación creada correctamente.</div>
            <?php endif; ?>

            <?php
            $posts = getPosts($pdo);
            if ($posts):
                foreach ($posts as $post):
            ?>
            <div class="card mb-4">
                <div class="card-header aux text-white d-flex align-items-center">
                    <img src="<?php echo $post['profile_image'] ?: 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg'; ?>" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Imagen de perfil" role="img" aria-label="Imagen de perfil">
                    <a class="text-decoration-none text-body" href="<?php echo ($post['user_id'] == $_SESSION['usuario_id']) ? 'perfil.php' : 'friends.php?friend_id=' . $post['user_id']; ?>" aria-label="Ver perfil de <?php echo htmlspecialchars($post['username']); ?>">
                        <h5 class="text-white mb-2"><?php echo htmlspecialchars($post['username']); ?></h5>
                    </a>
                </div>
                <div class="card-body">
                    <?php if (!empty($post['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="img-fluid rounded mb-3" style="max-height: 400px; width: 100%; object-fit: cover;" alt="Imagen del post" role="img" aria-label="Imagen del post">
                    <?php endif; ?>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                    <p class="text-muted"><small>Publicado el <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></small></p>
                </div>
                <div class="card-footer">
                    <div data-bs-toggle="collapse" data-bs-target="#comentarios-<?php echo $post['id']; ?>" role="button" tabindex="0" aria-expanded="false" aria-controls="comentarios-<?php echo $post['id']; ?>" aria-label="Mostrar u ocultar comentarios para este post" style="cursor: pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Comentarios">
                            <path fill="none" stroke="#241C7E" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.71 9.387q.196.763.25 1.575a20 20 0 0 1 0 2.522c-.274 4.246-3.606 7.628-7.79 7.906a33 33 0 0 1-4.34 0a4.9 4.9 0 0 1-1.486-.34c-.512-.21-.768-.316-.899-.3c-.13.016-.319.155-.696.434c-.666.491-1.505.845-2.75.814c-.629-.015-.943-.023-1.084-.263s.034-.573.385-1.238c.487-.923.795-1.98.328-2.826c-.805-1.209-1.488-2.64-1.588-4.187a20 20 0 0 1 0-2.522c.274-4.246 3.606-7.628 7.79-7.906A32 32 0 0 1 11 3m.995 9.5h.01m3.986 0H16m-8 0h.009M22 4.5h-8m8 0c0-.7-1.994-2.008-2.5-2.5M22 4.5c0 .7-1.994 2.008-2.5 2.5" color="#241C7E"></path>
                        </svg>

                        <form action="" method="POST" class="d-inline" aria-label="Dar like">
                            <input type="hidden" name="like_post_id" value="<?php echo $post['id']; ?>">
                            <?php 
                            $hasLiked = hasLiked($pdo, $post['id'], $_SESSION['usuario_id']);
                            $likesCount = getLikesCount($pdo, $post['id']);
                            ?>
                            <button type="submit" class="btn p-0 border-0 bg-transparent" aria-label="<?php echo $hasLiked ? 'Quitar like' : 'Dar like'; ?>">
                                <img src="<?php echo $hasLiked ? 'img/like.svg' : 'img/like2.svg'; ?>" alt="Like" class="ms-2" style="width: 30px; cursor: pointer;">
                            </button>
                            <span class="ms-1"><?php echo $likesCount; ?></span>
                        </form>
                    </div>
                    
                    <div class="collapse mt-3" id="comentarios-<?php echo $post['id']; ?>" role="region" aria-label="Comentarios de este post">
                        <div class="card card-body">
                            <form action="" method="POST" role="form" aria-label="Añadir comentario">
                                <textarea class="form-control mb-2" name="comentario" placeholder="Escribe tu comentario" required aria-label="Comentario"></textarea>
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary btn-sm" aria-label="Guardar comentario">Guardar</button>
                                </div>
                            </form>
                            <hr>
                            <?php
                            $comments = getComments($pdo, $post['id']);
                            if ($comments):
                                foreach ($comments as $comment):
                            ?>
                                <div class="d-flex mb-3" role="article" aria-label="Comentario de <?php echo htmlspecialchars($comment['username']); ?>">
                                    <img src="<?php echo $comment['profile_image'] ?: 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg'; ?>" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Perfil de <?php echo htmlspecialchars($comment['username']); ?>" role="img" aria-label="Imagen de perfil de <?php echo htmlspecialchars($comment['username']); ?>">
                                    <div>
                                        <strong><?php echo htmlspecialchars($comment['username']); ?></strong><br>
                                        <p class="mb-1"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                                        <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php
                                endforeach;
                            else:
                                echo "<p class='text-muted'>No hay comentarios aún.</p>";
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>


<script>
    document.querySelectorAll('.like').forEach(likeBtn => {
    // Guardamos la imagen original
    const originalSrc = likeBtn.src;
    const likedSrc = 'img/like.svg';
    let isLiked = false;

    likeBtn.addEventListener('click', function() {
        if (isLiked) {
            this.src = originalSrc; 
            isLiked = false;
        } else {
            this.src = likedSrc; 
            isLiked = true;
        }
    });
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
