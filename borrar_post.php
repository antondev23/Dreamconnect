<?php
session_start();
require_once 'models/conexion.php';
require_once 'funciones.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = (int) $_POST['post_id'];

    // Verifica si el post pertenece al usuario
    $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();

    if ($post && $post['user_id'] === $_SESSION['usuario_id']) {
        $delete = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $delete->execute([$post_id]);
        header("Location: perfil.php?msg=post_eliminado");
        exit();
    } else {
        echo "No tienes permiso para eliminar este post.";
    }
}
