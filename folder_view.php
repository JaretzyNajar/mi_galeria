<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$folder_id = (int)($_GET['id'] ?? 0);

// validar carpeta
$stmt = $pdo->prepare('SELECT * FROM folders WHERE id = ?');
$stmt->execute([$folder_id]);
$folder = $stmt->fetch();
if (!$folder || $folder['user_id'] != $user_id) {
    die('Carpeta no encontrada o sin permiso.');
}

// obtener imágenes de la carpeta
$stmt = $pdo->prepare('SELECT * FROM images WHERE folder_id = ? ORDER BY uploaded_at DESC');
$stmt->execute([$folder_id]);
$images = $stmt->fetchAll();

// obtener otras carpetas para mover
$stmt = $pdo->prepare('SELECT * FROM folders WHERE user_id = ? AND id != ? ORDER BY created_at DESC');
$stmt->execute([$user_id, $folder_id]);
$other_folders = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Carpeta: <?=esc($folder['name'])?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-6">
  <div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-2xl font-semibold">📁 <?=esc($folder['name'])?></h1>
      <div class="flex gap-2">
        <a href="/folders.php" class="px-3 py-1 bg-gray-200 rounded">Volver</a>
        <a href="/gallery.php" class="px-3 py-1 bg-gray-200 rounded">Mi galería</a>
      </div>
    </div>

    <div class="bg-white p-4 rounded shadow mb-6">
      <form action="/upload.php" method="post" enctype="multipart/form-data" class="flex gap-2 items-center">
        <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
        <input type="hidden" name="folder_id" value="<?=esc($folder_id)?>">
        <input type="file" name="image" accept="image/*" required>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Subir a carpeta</button>
      </form>
    </div>

    <?php if (empty($images)): ?>
      <div class="bg-white p-6 rounded shadow text-center">No hay imágenes en esta carpeta.</div>
    <?php else: ?>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        <?php foreach ($images as $img): ?>
          <div class="bg-white rounded shadow overflow-hidden">
            <img src="/uploads/<?=urlencode($img['filename'])?>" class="w-full h-44 object-cover" alt="<?=esc($img['original_name'])?>">
            <div class="p-3">
              <div class="text-sm text-gray-700 truncate"><?=esc($img['original_name'])?></div>

              <form method="post" action="/move_image.php" class="mt-2 flex gap-2">
                <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
                <input type="hidden" name="image_id" value="<?=esc($img['id'])?>">
                <select name="target_folder" class="flex-1 p-1 border rounded">
                  <option value="">Mover a...</option>
                  <?php foreach ($other_folders as $of): ?>
                    <option value="<?=esc($of['id'])?>"><?=esc($of['name'])?></option>
                  <?php endforeach; ?>
                </select>
                <button class="px-2 py-1 bg-green-600 text-white rounded">Mover</button>
              </form>

              <form method="post" action="/delete_image.php" class="mt-2">
                <input type="hidden" name="csrf_token" value="<?=csrf_token()?>">
                <input type="hidden" name="image_id" value="<?=esc($img['id'])?>">
                <button class="w-full px-2 py-1 bg-red-500 text-white rounded" onclick="return confirm('Eliminar imagen?')">Eliminar</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
