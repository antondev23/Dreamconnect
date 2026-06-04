<?php
session_start();
if (!isset($_SESSION['usuario_id']) || !isset($_GET['friend_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'funciones.php';

$user_id = $_SESSION['usuario_id'];
$friend_id = filter_var($_GET['friend_id'], FILTER_SANITIZE_NUMBER_INT);
$usernameFriend = isset($_GET['username']) ? $_GET['username'] : null;

if ($user_id == $friend_id) {
    header("Location: perfil.php?friend_id=$friend_id");
    exit();
}


$chat_id = obtenerChatId($pdo, $user_id, $friend_id);
if (!$chat_id) {
    try {
        $stmt = $pdo->prepare("INSERT INTO chats (user1_id, user2_id) VALUES (:user1, :user2)");
        $stmt->execute([':user1' => $user_id, ':user2' => $friend_id]);
        $chat_id = $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Error al crear chat: " . $e->getMessage());
        echo "<div class='alert alert-danger'>No se pudo crear el chat.</div>";
        exit();
    }
}

header("Location: mensajes.php?chat_id=$chat_id&friend_id=$friend_id&usernameFriend=$usernameFriend");
exit();
?>
