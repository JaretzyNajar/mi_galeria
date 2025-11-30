<?php
require_once __DIR__ . '/../config.php';

if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Carpeta no especificada.");
}

$folderId = intval($_GET["id"]);

// obtener carpeta
$stmt = $pdo->prepare("SELECT * FROM folders WHERE id = ?");
$stmt->execute([$folderId]);
$folder = $stmt->fetch();

if (!$folder) {
    die("Carpeta no encontrada.");
}

// permisos
if (!is_admin() && $folder["user_id"] != $_SESSION["user_id"]) {
    die("No tienes permisos para eliminar esta carpeta.");
}

// borrar imágenes físicas
$stmt = $pdo->prepare("SELECT filename FROM images WHERE folder_id = ?");
$stmt->execute([$folderId]);
$images = $stmt->fetchAll();

foreach ($images as $img) {
    $path = __DIR__ . "/uploads/" . $img["filename"];
    if (file_exists($path)) {
        unlink($path);
    }
}

// borrar imágenes de DB
$pdo->prepare("DELETE FROM images WHERE folder_id = ?")->execute([$folderId]);

// borrar carpeta
$pdo->prepare("DELETE FROM folders WHERE id = ?")->execute([$folderId]);

header("Location: /gallery.php");
exit;
