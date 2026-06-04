<?php
require_once 'models/conexion.php';

header('Content-Type: application/json');

try {
    // Validar que `username` esté presente y no vacío
    if (!isset($_GET['username']) || empty(trim($_GET['username']))) {
        echo json_encode(['success' => false, 'error' => 'Falta el parámetro username']);
        exit;
    }

    $username = trim($_GET['username']); // Usamos el nombre de usuario como texto

    // Buscar el usuario en la base de datos usando el nombre de usuario
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode(['success' => true, 'user_id' => $user['id']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
