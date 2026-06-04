<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'funciones.php'; // Maneja la conexión $pdo

$friend_id = null;
if (isset($_GET['friend_id']) && is_numeric($_GET['friend_id'])) {
    $friend_id = filter_var($_GET['friend_id'], FILTER_SANITIZE_NUMBER_INT);
} else {
    $friend_id = $_SESSION['usuario_id'];
}
$user_id = $_SESSION['usuario_id'];

$friend_info = getFriendProfileInfo($pdo, $friend_id);
if (!$friend_info) {
    echo "<div class='alert alert-danger'>No se pudo recuperar la información del perfil del usuario.</div>";
    exit;
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['follow']) && isset($_POST['follow_friend_id'])) {
        $follow_friend_id = filter_var($_POST['follow_friend_id'], FILTER_SANITIZE_NUMBER_INT);
        if ($follow_friend_id && $follow_friend_id != $user_id) {
            seguirUsuario($pdo, $user_id, $follow_friend_id);
        }
    } elseif (isset($_POST['unfollow']) && isset($_POST['unfollow_friend_id'])) {
        $unfollow_friend_id = filter_var($_POST['unfollow_friend_id'], FILTER_SANITIZE_NUMBER_INT);
        if ($unfollow_friend_id && $unfollow_friend_id != $user_id) {
            dejarDeSeguirUsuario($pdo, $user_id, $unfollow_friend_id);
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?friend_id=" . $friend_id);
    exit();
}

$chat_id = obtenerChatId($pdo, $user_id, $friend_id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - Perfil de <?php echo htmlspecialchars($friend_info['username'] ?? 'Usuario'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="mb-4">
                <a href="home.php" class="text-decoration-none text" aria-label="Regresar a la página principal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Icono de regresar" aria-hidden="true">
                        <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
                    </svg>
                    Regresar
                </a>
            </div>

            <div class="card shadow-sm" role="region" aria-label="Perfil de <?php echo htmlspecialchars($friend_info['nombre'] ?? 'Nombre del Usuario'); ?>">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="profile-image-container mx-auto">
                            <img src="<?php echo getFriendProfileImage($pdo, $friend_id); ?>" class="profile-image rounded-circle" alt="Imagen de perfil de <?php echo htmlspecialchars($friend_info['nombre'] ?? 'usuario'); ?>" role="img">
                        </div>
                        <h3 class="mt-3" tabindex="0"><?php echo htmlspecialchars($friend_info['nombre'] ?? 'Nombre del Usuario'); ?></h3>
                        <p class="text-muted" tabindex="0">@<?php echo htmlspecialchars($friend_info['username'] ?? 'username'); ?></p>
                        <h5 class="text-center" id="habilidadesLabel">Habilidades</h5>
                        <div role="group" aria-labelledby="habilidadesLabel">
                            <?php
                            $skills = getSkillsFriend($pdo, $friend_id);
                            if ($skills) {
                                foreach ($skills as $skill) {
                                    echo "<li class='list-group-item' role='listitem'> <p class='text-muted mb-0 skills'>" . htmlspecialchars($skill['skill_name']) . "</p></li>";
                                }
                            } else {
                                echo "<p class='text-muted'>No tienes habilidades.</p>";
                            }
                            ?>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4" aria-label="<?php echo countFollowers($pdo, $friend_id); ?> Seguidores">
                                <h4><?php echo countFollowers($pdo, $friend_id); ?></h4>
                                <h6>Seguidores</h6>
                            </div>
                            <div class="col-4" aria-label="<?php echo countPostsPerfil($pdo, $friend_id); ?> Posts">
                                <h4><?php echo countPostsPerfil($pdo, $friend_id); ?></h4>
                                <h6>Posts</h6>
                            </div>
                            <div class="col-4" aria-label="<?php echo countFollowing($pdo, $friend_id); ?> Seguidos">
                                <h4><?php echo countFollowing($pdo, $friend_id); ?></h4>
                                <h6>Seguidos</h6>
                            </div>
                        </div>

                        <form action="" method="POST" role="form" aria-label="Seguir o dejar de seguir usuario">
                            <input type="hidden" name="follow_friend_id" value="<?php echo $friend_id; ?>">
                            <input type="hidden" name="unfollow_friend_id" value="<?php echo $friend_id; ?>">
                            <?php
                            $following = estaSiguiendo($pdo, $user_id, $friend_id);
                            if ($following) {
                                echo "<input type='hidden' name='unfollow' value='unfollow'>";
                                echo "<button type='submit' class='btn btn-danger mb-2' aria-label='Dejar de seguir'>Dejar de seguir</button>";
                            } else {
                                echo "<input type='hidden' name='follow' value='follow'>";
                                echo "<button type='submit' class='btn btn-success mb-2' aria-label='Seguir'>Seguir</button>";
                            }
                            ?>
                        </form>

                        <button class="text mb-2" role="button" aria-label="Iniciar chat con <?php echo htmlspecialchars($friend_info['username'] ?? 'usuario'); ?>">
                            <a href="crear_chat.php?friend_id=<?php echo $friend_id; ?>&username=<?php echo $friend_info['username']?>&chat_id=<?php echo $chat_id; ?>" class="text-decoration-none text-white" role="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Icono de chat" aria-hidden="true">
                                    <path fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.9 9.9 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8"/>
                                </svg>
                                Chat
                            </a>
                        </button>
                    </div>

                    <h4 class="mb-4 text-center" tabindex="0">Publicaciones de <?php echo htmlspecialchars($friend_info['username'] ?? 'Este usuario'); ?></h4>
                    <div role="region" aria-label="Publicaciones de <?php echo htmlspecialchars($friend_info['username'] ?? 'este usuario'); ?>">
                        <?php getFriendPosts($pdo, $friend_id); ?>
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
    <script src="accessibility.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
