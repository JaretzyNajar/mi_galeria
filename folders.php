<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$errors = [];

// Crear carpeta (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    if (!csrf_check($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $errors[] = 'El nombre no puede estar vacío.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO folders (user_id, name) VALUES (?, ?)');
        $stmt->execute([$user_id, $name]);
        header('Location: /folders.php');
        exit;
    }
}

// Obtener carpetas del usuario
$stmt = $pdo->prepare('SELECT * FROM folders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$folders = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mis Carpetas</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-6">
  <div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-semibold">Mis carpetas</h1>
      <a href="/gallery.php" class="px-3 py-1 bg-gray-200 rounded">Volver a galería</a>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="mb-4 text-red-700 bg-red-50 p-3 rounded">
        <?php foreach ($errors as $e) echo '<div>'.esc($e).'</div>'; ?>
      </div>
    <?php endif; ?>

    <div class="bg-white p-4 rounded shadow mb-6">
      <form method="post" class="flex gap-2 items-center">
        <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
        <input type="hidden" name="action" value="create">
        <input name="name" placeholder="Nombre de la carpeta" required class="p-2 border rounded flex-1">
        <button class="px-4 py-2 bg-green-600 text-white rounded">Crear</button>
      </form>
    </div>

    <?php if (empty($folders)): ?>
      <div class="bg-white p-6 rounded shadow text-center">No tienes carpetas todavía.</div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($folders as $f): ?>
          <div class="bg-white rounded shadow p-4 flex items-center justify-between">
            <div>
              <a class="text-lg font-medium" href="/folder_view.php?id=<?=esc($f['id'])?>">📁 <?=esc($f['name'])?></a>
              <div class="text-sm text-gray-500">Creada: <?=esc($f['created_at'])?></div>
            </div>
            <div class="flex gap-2">
              <form method="post" action="/delete_folder.php" onsubmit="return confirm('Borrar carpeta y sus imágenes?');">
                <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
                <input type="hidden" name="folder_id" value="<?=esc($f['id'])?>">
                <button class="px-3 py-1 bg-red-500 text-white rounded">Borrar</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
