<?php
require_once __DIR__ . '/../config.php';

if (!is_logged() || !is_admin()) {
    header("Location: /login.php");
    exit;
}

$id = $_GET["id"] ?? null;
if (!$id) {
    die("ID no válido.");
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

header("Location: /admin_users.php");
exit;
