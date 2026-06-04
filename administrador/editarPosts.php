<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../index.php');
    exit();
}

require_once '../models/conexion.php';

// Validar ID
if (!isset($_GET['id'])) {
    header('Location: admin.php');
    exit();
}

$id = intval($_GET['id']);

// Obtener post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo "Publicación no encontrada.";
    exit();
}

// Obtener comentarios asociados
$stmtComentarios = $pdo->prepare("
    SELECT comments.*, users.username 
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE comments.post_id = ?
");
$stmtComentarios->execute([$id]);
$comentarios = $stmtComentarios->fetchAll(PDO::FETCH_ASSOC);

// Si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Actualizar post
    $nuevoContenido = $_POST['content'];
    $nuevaImagen = $_POST['image_url'];
    $updatePost = $pdo->prepare("UPDATE posts SET content = ?, image_url = ? WHERE id = ?");
    $updatePost->execute([$nuevoContenido, $nuevaImagen, $id]);

    // Actualizar comentarios
    if (isset($_POST['comentarios']) && is_array($_POST['comentarios'])) {
        foreach ($_POST['comentarios'] as $comentarioId => $nuevoTexto) {
            $updateComentario = $pdo->prepare("UPDATE comments SET content = ? WHERE id = ?");
            $updateComentario->execute([$nuevoTexto, $comentarioId]);
        }
    }

    header("Location: posts.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Editar Publicación y Comentarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="mb-4">
        <a href="../admin.php" class="text-decoration-none text">
             <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"><path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/></svg>
               Regresar
          </a>
     </div>
        <h2 class="mb-4">Editar publicación</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="content" class="form-label">Contenido de la publicación</label>
                <textarea name="content" id="content" rows="4" class="form-control" required><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="image_url" class="form-label">URL de la imagen</label>
                <input type="text" name="image_url" id="image_url" class="form-control" value="<?php echo htmlspecialchars($post['image_url']); ?>">
            </div>

            <?php if ($comentarios): ?>
                <h4 class="mt-4">Editar Comentarios</h4>
                <?php foreach ($comentarios as $comentario): ?>
                    <div class="mb-3">
                    <label class="form-label">Comentario de <?php echo htmlspecialchars($comentario['username']); ?>:</label>
                        <textarea name="comentarios[<?php echo $comentario['id']; ?>]" rows="2" class="form-control"><?php echo htmlspecialchars($comentario['content']); ?></textarea>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Esta publicación no tiene comentarios.</p>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary mt-3">Guardar todos los cambios</button>
            <a href="posts.php" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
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
</body>
</html>
