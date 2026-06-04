<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'models/conexion.php';
require_once 'funciones.php';

$user_id = $_SESSION['usuario_id'];
$username = $_SESSION['username'] ?? 'Usuario';



// Obtener la lista de chats del usuario con el otro usuario explícitamente
$sql = "SELECT 
            c.id AS chat_id,
            CASE 
                WHEN c.user1_id = :user_id THEN c.user2_id 
                ELSE c.user1_id 
            END AS other_user_id,
            u.username
        FROM chats c 
        JOIN users u ON u.id = CASE 
            WHEN c.user1_id = :user_id THEN c.user2_id 
            ELSE c.user1_id 
        END
        WHERE (c.user1_id = :user_id OR c.user2_id = :user_id)";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$chats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamConnect - Mis Chats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        .chat-list {
            max-height: 500px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        .chat-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .chat-item:hover {
            background-color: #f8f9fa;
        }
    </style>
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
    <div class="col-md-8 col-lg-6">
      <div class="mb-4">
        <a href="home.php" class="text-decoration-none text" aria-label="Regresar a la página de inicio">
          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" role="img" aria-label="Icono de regresar" aria-hidden="true">
            <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
          </svg>
          Regresar
        </a>
      </div>

      <div class="card shadow-sm" role="region" aria-label="Lista de mis chats">
        <div class="card-body">
          <h2 class="text-center mb-4">Mis Chats</h2>
          <?php if (empty($chats)): ?>
            <p class="text-center" tabindex="0">No tienes chats activos.</p>
          <?php else: ?>
            <div class="chat-list" role="list" aria-label="Chats activos">
              <?php foreach ($chats as $chat): ?>
                <a href="mensajes.php?friend_id=<?php echo htmlspecialchars($chat['other_user_id']); ?>&usernameFriend=<?php echo htmlspecialchars($chat['username']); ?>&chat_id=<?php echo htmlspecialchars($chat['chat_id']); ?>" class="text-decoration-none" id="mensaje-alerta" aria-label="Chat con @<?php echo htmlspecialchars($chat['username']); ?>">
                  <div class="chat-item d-flex justify-content-between align-items-center text" role="listitem">
                    <span>Chat con @<?php echo htmlspecialchars($chat['username']); ?></span>
                    <span class="badge aux" id="notificacion" aria-label="Nuevo chat">Nuevo</span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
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
<script src="websocket/cliente.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>