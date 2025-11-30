<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /gallery.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !csrf_check($_POST['csrf_token'])) {
    die('Token CSRF inválido.');
}

$image_id = (int)($_POST['image_id'] ?? 0);
if (!$image_id) header('Location: /gallery.php');

$stmt = $pdo->prepare('SELECT * FROM images WHERE id = ?');
$stmt->execute([$image_id]);
$img = $stmt->fetch();
if (!$img) header('Location: /gallery.php');

if ($img['user_id'] != $_SESSION['user_id'] && !is_admin()) {
    die('Sin permiso.');
}

$path = __DIR__ . '/../uploads/' . $img['filename'];
if (file_exists($path)) unlink($path);

$del = $pdo->prepare('DELETE FROM images WHERE id = ?');
$del->execute([$image_id]);

header('Location: /gallery.php');
exit;
