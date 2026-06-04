<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'models/conexion.php';
require_once 'funciones.php';

$usuario_en_sesion = $_SESSION['usuario_id'];  // El que está logueado
$friend_id = isset($_GET['friend_id']) ? (int) $_GET['friend_id'] : null; // ID del usuario
$chat_id = isset($_GET['chat_id']) ? (int) $_GET['chat_id'] : null; // ID del chat
$usernameFriend = isset($_GET['usernameFriend']) ? $_GET['usernameFriend'] : null;
if (!$friend_id) {
    echo "Error: No se especificó un usuario para chatear.";
    exit();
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
<nav class="navbar navbar-expand-lg justify-content-center navbar-dark" aria-label="Menú principal">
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
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.9 9.9 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8"/>
            </svg>
            Chats
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid py-4">
  <a href="chats.php" class="text-decoration-none text" aria-label="Volver a la lista de chats">
    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true">
      <path fill="#241C7E" d="m4 10l-.707.707L2.586 10l.707-.707zm17 8a1 1 0 1 1-2 0zM8.293 15.707l-5-5l1.414-1.414l5 5zm-5-6.414l5-5l1.414 1.414l-5 5zM4 9h10v2H4zm17 7v2h-2v-2zm-7-7a7 7 0 0 1 7 7h-2a5 5 0 0 0-5-5z"/>
    </svg>
    Regresar
  </a>
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <h3 class="text-center text">Chat con <?php echo htmlspecialchars($usernameFriend); ?></h3>
      <div id="chat-container" class="aux" role="region" aria-label="Área de chat">
        <div id="messages" class="overflow-auto bg-white" role="log" aria-live="polite"></div>
        <div>
          <form class="input-group mb-3 form-container" role="form" aria-label="Enviar mensaje">
            <input type="hidden" id="username" value="<?php echo $usuario_en_sesion ;?>">
            <input type="hidden" id="destinatarioId" value="<?php echo $friend_id; ?>">
            <input type="hidden" id="chatId" value="<?php echo $chat_id; ?>">
            <input type="text" id="message-input" class="form-control rounded" 
                   placeholder="Escribe un mensaje..." 
                   aria-label="Mensaje a enviar" aria-describedby="button-addon2">
            <button class="btn btn-success" id="send-btn">Enviar</button>
            <span id="button-addon2" class="visually-hidden">Botón para enviar mensaje</span>
          </form>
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
<script src="websocket/cliente.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
