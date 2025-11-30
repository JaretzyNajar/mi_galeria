<?php
require __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    exit("Acceso denegado");
}

$id = $_POST["id"];

// No borrar al admin actual
if ($id == $_SESSION["user_id"]) {
    die("No puedes borrarte a ti mismo.");
}

// Eliminar imágenes del usuario (por el ON DELETE CASCADE ya se borran)
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_users.php");
exit;
?>
