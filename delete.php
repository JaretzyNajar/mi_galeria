<?php
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$is_admin = ($_SESSION["role"] === "admin");

if (!isset($_POST["id"])) {
    die("Solicitud inválida.");
}

$image_id = intval($_POST["id"]);

// Si es admin, puede borrar cualquier imagen.
// Si es usuario normal, solo puede borrar sus imágenes.
if ($is_admin) {
    $stmt = $conn->prepare("SELECT filename FROM images WHERE id=?");
    $stmt->bind_param("i", $image_id);
} else {
    $stmt = $conn->prepare("SELECT filename FROM images WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $image_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No tienes permiso para borrar esta imagen.");
}

$row = $result->fetch_assoc();
$filename = $row["filename"];

// Borrar archivo físico
$file_path = "uploads/" . $filename;
if (file_exists($file_path)) {
    unlink($file_path);
}

// Borrar registro de base de datos
$del = $conn->prepare("DELETE FROM images WHERE id=?");
$del->bind_param("i", $image_id);
$del->execute();

header("Location: gallery.php");
exit;
?>
