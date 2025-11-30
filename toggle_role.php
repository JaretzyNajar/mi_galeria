<?php
require __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    exit("Acceso denegado");
}

$id = $_POST["id"];

// No permitir que el admin se borre a sí mismo
if ($id == $_SESSION["user_id"]) {
    die("No puedes cambiar tu propio rol.");
}

$stmt = $conn->prepare("SELECT role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

$new_role = ($res["role"] === "admin") ? "user" : "admin";

$upd = $conn->prepare("UPDATE users SET role=? WHERE id=?");
$upd->bind_param("si", $new_role, $id);
$upd->execute();

header("Location: admin_users.php");
?>
