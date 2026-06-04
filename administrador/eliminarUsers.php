<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../index.php');
    exit();
}

require_once '../models/conexion.php';

// Validar ID
if (!isset($_POST['id'])) {
    header('Location: admin.php');
    exit();
}

$id = intval($_POST['id']);

// Eliminar usuario
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

header("Location: adminUsers.php");
exit();