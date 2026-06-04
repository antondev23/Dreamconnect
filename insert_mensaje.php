<?php
require_once 'models/conexion.php';

header('Content-Type: application/json');

try {
    if (!isset($_POST['chat_id'], $_POST['sender_id'], $_POST['receiver'], $_POST['content'])) {
        echo json_encode(['success' => false, 'error' => 'Faltan parámetros']);
        exit;
    }

    $chat_id = filter_var($_POST['chat_id'], FILTER_VALIDATE_INT);
    $sender_id = filter_var($_POST['sender_id'], FILTER_VALIDATE_INT);
    $receiver_id = filter_var($_POST['receiver'], FILTER_VALIDATE_INT);
    $content = trim($_POST['content']);

    if (!$chat_id || !$sender_id || !$receiver_id || empty($content)) {
        echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
        exit;
    }

    $stmtVerify = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id IN (:sender_id, :receiver)");
    $stmtVerify->bindParam(':sender_id', $sender_id, PDO::PARAM_INT);
    $stmtVerify->bindParam(':receiver', $receiver_id, PDO::PARAM_INT);
    $stmtVerify->execute();

    if ($stmtVerify->fetchColumn() < 2) {
        echo json_encode(['success' => false, 'error' => 'Usuarios no encontrados en la BD']);
        exit;
    }

    // **Insertar mensaje en la BD**    
    $stmt = $pdo->prepare("INSERT INTO messages (chat_id, sender_id, receiver, content, sent_at) 
                           VALUES (:chat_id, :sender_id, :receiver, :content, NOW())");
    $stmt->bindParam(':chat_id', $chat_id, PDO::PARAM_INT);
    $stmt->bindParam(':sender_id', $sender_id, PDO::PARAM_INT);
    $stmt->bindParam(':receiver', $receiver_id, PDO::PARAM_INT);
    $stmt->bindParam(':content', $content, PDO::PARAM_STR);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        $errorInfo = $stmt->errorInfo();
        echo json_encode(['success' => false, 'error' => 'Error SQL: ' . $errorInfo[2]]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
