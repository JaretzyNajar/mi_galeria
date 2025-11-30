<?php
require_once __DIR__ . '/../config.php';

if (!is_logged() || !is_admin()) {
    header("Location: /login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("ID de usuario no especificado");
}

$userId = intval($_GET["id"]);

// evitar que el admin se elimine a sí mismo
if ($userId == $_SESSION["user_id"]) {
    die("❌ No puedes eliminar tu propia cuenta.");
}

// eliminar imágenes del usuario
$stmt = $pdo->prepare("SELECT filename FROM images WHERE user_id = ?");
$stmt->execute([$userId]);
$images = $stmt->fetchAll();

foreach ($images as $img) {
    $filePath = __DIR__ . "/uploads/" . $img["filename"];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// eliminar registros de la BD
$pdo->prepare("DELETE FROM images WHERE user_id = ?")->execute([$userId]);
$pdo->prepare("DELETE FROM folders WHERE user_id = ?")->execute([$userId]);
$pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);

header("Location: /admin_users.php?deleted=1");
exit;
