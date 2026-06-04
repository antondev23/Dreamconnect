<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../index.php');
    exit();
}

require_once '../models/conexion.php';
require_once '../funciones.php';



function allPosts($pdo) {
    $sql = "
        SELECT 
            posts.*, 
            user.username,
            (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS total_likes,
            (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS total_comentarios
        FROM posts
        JOIN users user ON posts.user_id = user.id
        ORDER BY posts.created_at DESC
    ";
    $resultado = $pdo->query($sql);
    return $resultado->fetchAll(PDO::FETCH_ASSOC);
}




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<nav class="navbar navbar-expand-lg justify-content-center navbar-dark ">
  <div class="container-fluid justify-content-center">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav text-center "> 
        <li class="nav-item my-2 "> 
          <a href="../admin.php" class="nav-link d-flex align-items-center text-white">
            <?php
            $imagen = getImagen($pdo);
            if ($imagen) {
                echo "<img id='perfil-img' src='{$imagen}' alt='' class='img-fluid rounded-circle'>";
            } else {
                echo "<img src='https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg' alt='' class='img-fluid w-25 rounded-circle'>";
            }
            ?>
            Administrador
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<body>

    <div class="container-fluid">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                <div class="mb-4">
                            <a href="../admin.php" class="text-decoration-none text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"><path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/></svg>
                                Regresar
                            </a>
                        </div>
                        <div class="mb-4 bg-body-tertiary rounded-3">
                            <div class="container-fluid">
                                <h1 class="display-5 fw-bold"># de publicaciones</h1>
                                    <table class="table-striped text-center">
                                        <thead>
                                            <tr>
                                                <th scope="col">Usuario</th>
                                                <th scope="col">Contenido</th>
                                                <th scope="col">Imagen</th>
                                                <th scope="col">Likes</th>
                                                <th scope="col">Comentarios</th>
                                                <th scope="col">Opciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $posts = allPosts($pdo);
                                            foreach ($posts as $post):
                                            ?>
                                            <tr>
                                                <td><?php echo $post['username']; ?></td>
                                                <td><?php echo $post['content']; ?></td>
                                                <td>
                                                    <img src="<?php echo $post['image_url']; ?>" class="img-fluid rounded" alt="Imagen de la publicación">
                                                </td>
                                                <td><?php echo $post['total_likes']; ?></td>
                                                <td><?php echo $post['total_comentarios']; ?></td>
                                                <td>
                                                    <a href="editarPosts.php?id=<?php echo $post['id']; ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><defs><mask id="ipTEditTwo0"><g fill="none" stroke="#fff" stroke-linejoin="round" stroke-width="4"><path stroke-linecap="round" d="M42 26v14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h14"/><path fill="#555555" d="M14 26.72V34h7.317L42 13.308L34.695 6z"/></g></mask></defs><path fill="#241C7E" d="M0 0h48v48H0z" mask="url(#ipTEditTwo0)"/></svg>
                                                    </a>

                                                    <form action="eliminarPosts.php" method="POST">
                                                        <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                                        <button onclick="return confirm('¿Estás seguro de que quieres eliminar esta publicación?')" type="submit" class="btn btn-danger">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#fff" d="M17 4h5v2h-2v15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6H2V4h5V2h10zM9 9v8h2V9zm4 0v8h2V9z"/></svg>
                                                        </button>
                                                    </form>
                                                    
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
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
                <button class="text-white" onclick="accessibility.toggleInvert()">Blanco y negro</button>
                <button class="text-white" onclick="accessibility.toggleContrast()">Alto contraste</button>
                <button class="text-white" onclick="accessibility.reset()">Restablecer</button>
                <button class="text-white" onclick="accessibility.closeModal()">Cerrar</button>
            </div>
        </div>
<script src="../accessibility.js"></script> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>