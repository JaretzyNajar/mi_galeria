<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /gallery.php'); exit;
}
if (!isset($_POST['csrf_token']) || !csrf_check($_POST['csrf_token'])) {
    die('Token CSRF inválido.');
}

$image_id = (int)($_POST['image_id'] ?? 0);
$target = isset($_POST['target_folder']) && $_POST['target_folder'] !== '' ? (int)$_POST['target_folder'] : null;

// comprobar imagen existe y pertenece al usuario (o admin)
$stmt = $pdo->prepare('SELECT * FROM images WHERE id = ?');
$stmt->execute([$image_id]);
$img = $stmt->fetch();
if (!$img) { header('Location: /gallery.php'); exit; }
if ($img['user_id'] != $_SESSION['user_id'] && !is_admin()) {
    die('Sin permiso.');
}

// si target no es null validar carpeta
if ($target !== null) {
    $stmt = $pdo->prepare('SELECT * FROM folders WHERE id = ?');
    $stmt->execute([$target]);
    $f = $stmt->fetch();
    if (!$f || $f['user_id'] != $_SESSION['user_id']) {
        die('Carpeta destino inválida.');
    }
}

// actualizar folder_id
$upd = $pdo->prepare('UPDATE images SET folder_id = ? WHERE id = ?');
$upd->execute([$target, $image_id]);

// redirigir a carpeta destino o galería
if ($target !== null) header('Location: /folder_view.php?id=' . $target);
else header('Location: /gallery.php');
exit;
