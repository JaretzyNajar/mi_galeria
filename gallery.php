<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';


if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

$userId = $_SESSION["user_id"];

// cargar carpetas del usuario
$stmt = $pdo->prepare("SELECT * FROM folders WHERE user_id = ? ORDER BY name");
$stmt->execute([$userId]);
$folders = $stmt->fetchAll();

// determinar carpeta seleccionada
$currentFolder = $_GET["folder"] ?? null;

// cargar imágenes según carpeta
if ($currentFolder) {
    $stmt = $pdo->prepare("SELECT * FROM images WHERE user_id = ? AND folder_id = ?");
    $stmt->execute([$userId, $currentFolder]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM images WHERE user_id = ? AND folder_id IS NULL");
    $stmt->execute([$userId]);
}

$images = $stmt->fetchAll();
?>

<h1 class="text-3xl font-bold mb-6">📸 Mi Galería</h1>

<!-- Botón nueva carpeta -->
<div class="mb-4 flex justify-between items-center">
    <a href="/folders_create.php"
       class="px-3 py-2 bg-green-600 text-white rounded shadow">
        ➕ Nueva carpeta
    </a>

    <a href="/upload.php"
       class="px-3 py-2 bg-blue-600 text-white rounded shadow">
        ⬆ Subir imagen
    </a>
</div>

<!-- Lista de carpetas -->
<h2 class="text-xl font-semibold mb-2">Carpetas</h2>
<div class="flex gap-3 mb-6 flex-wrap">
    <!-- carpeta raíz -->
    <a href="/gallery.php"
       class="px-3 py-1 rounded <?= $currentFolder ? 'bg-gray-200' : 'bg-blue-200' ?>">
        🏠 Inicio
    </a>

    <?php foreach ($folders as $f): ?>
    <div class="flex items-center gap-2 px-3 py-1 rounded 
        <?= $currentFolder == $f["id"] ? 'bg-blue-300' : 'bg-gray-200' ?>">

        <a href="/gallery.php?folder=<?= $f["id"] ?>" class="flex-1">
            📁 <?= htmlspecialchars($f["name"]) ?>
        </a>

        
        

       
    </div>
    <!-- Botón renombrar -->
    <a href="/folder_edit.php?id=<?= $f["id"] ?>"
           class="text-yellow-600 font-bold hover:underline">Renombrar carpeta ✏️</a>
            <!-- Botón eliminar -->
        <a href="/folder_delete.php?id=<?= $f["id"] ?>"
           onclick="return confirm('¿Seguro que quieres eliminar esta carpeta y todas sus imágenes?');"
           class="text-red-600 font-bold hover:underline">Eliminar carpeta🗑️</a>
<?php endforeach; ?>

</div>

<!-- Imágenes -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php foreach ($images as $img): ?>
       <div class="bg-white p-2 shadow rounded">
    <img src="/uploads/<?= htmlspecialchars($img["filename"]) ?>"
         class="w-full h-40 object-cover rounded">

    <div class="flex justify-between mt-2">

    <!-- Renombrar imagen -->
    <a href="/image_edit.php?id=<?= $img["id"] ?>"
       class="text-yellow-600 font-bold hover:underline text-sm">✏️ Renombrar</a>

    <!-- Eliminar imagen -->
    <a href="/image_delete.php?id=<?= $img["id"] ?>"
       onclick="return confirm('¿Seguro que quieres eliminar esta imagen?');"
       class="text-red-600 font-bold hover:underline text-sm">🗑️ Eliminar</a>

</div>

</div>
    <?php endforeach; ?>
</div>
 