<?php
require_once 'models/conexion.php';
header('Content-Type: application/json');

if (!isset($_GET['chat_id'])) {
    echo json_encode(['success' => false, 'error' => 'chat_id requerido']);
    exit;
}

$chat_id = intval($_GET['chat_id']);

try {
    $stmt = $pdo->prepare("SELECT sender_id, receiver, content, sent_at FROM messages WHERE chat_id = :chat_id ORDER BY sent_at ASC");
    $stmt->bindParam(':chat_id', $chat_id, PDO::PARAM_INT);
    $stmt->execute();

    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'messages' => $messages]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
