<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';

if (!is_admin()) {
    echo "<p class='p-4 bg-red-200'>Acceso denegado</p>";
    exit;
}

// cargar todos los usuarios excepto admin
$stmt = $pdo->query("SELECT id, username FROM users WHERE role='user' ORDER BY username");
$users = $stmt->fetchAll();

$selectedUser = $_GET["id"] ?? null;
$folders = [];
$images = [];

if ($selectedUser) {
    // cargar carpetas del usuario
    $stmt = $pdo->prepare("SELECT * FROM folders WHERE user_id=? ORDER BY name");
    $stmt->execute([$selectedUser]);
    $folders = $stmt->fetchAll();

    // cargar imágenes del usuario
    $stmt = $pdo->prepare("SELECT * FROM images WHERE user_id=? ORDER BY id DESC");
    $stmt->execute([$selectedUser]);
    $images = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Administración de Usuarios</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6 bg-gray-100">
<h1 class="text-3xl font-bold mb-4">⚙ Panel de Administración</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
<?php if (isset($_GET["deleted"])): ?>
    <div class="bg-green-200 text-green-800 px-3 py-2 rounded mb-4">
        ✅ Usuario eliminado correctamente.
    </div>
<?php endif; ?>
    <!-- LISTA DE USUARIOS -->
    <?php foreach ($users as $u): ?>
    <div class="flex items-center justify-between mb-2 px-3 py-2 rounded 
        <?= $selectedUser == $u["id"] ? 'bg-blue-300' : 'bg-gray-200' ?>">

        <a href="admin_user.php?id=<?= $u["id"] ?>" class="flex-1">
            👤 <?= htmlspecialchars($u["username"]) ?>
        </a>

        <?php if ($u["id"] != $_SESSION["user_id"]): ?>
            <a href="admin_delete_user.php?id=<?= $u["id"] ?>"
               onclick="return confirm('¿Seguro que quieres eliminar este usuario?');"
               class="ml-3 px-2 py-1 bg-red-600 text-white rounded shadow">
               🗑 Eliminar
            </a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>



    <!-- CARPETAS DEL USUARIO -->
    <div class="bg-white p-4 rounded shadow">
        <?php if ($selectedUser): ?>
            <h2 class="text-xl font-semibold mb-3">Carpetas del usuario</h2>

            <?php if (!$folders): ?>
                <p class="text-gray-500">No hay carpetas.</p>
            <?php endif; ?>

            <ul>
            <?php foreach ($folders as $f): ?>
                <li class="mb-2 flex justify-between items-center bg-gray-100 p-2 rounded">
                    📁 <?= htmlspecialchars($f["name"]) ?>

                    <div class="flex gap-2">
                        <a href="folder_edit.php?id=<?= $f["id"] ?>"
                           class="px-2 py-1 bg-yellow-500 text-white rounded">
                            ✏ Editar
                        </a>

                        <a href="folder_delete.php?id=<?= $f["id"] ?>"
                           class="px-2 py-1 bg-red-600 text-white rounded"
                           onclick="return confirm('¿Eliminar carpeta y sus imágenes?');">
                            🗑 Eliminar
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
            </ul>

        <?php else: ?>
            <p class="text-gray-500">Selecciona un usuario.</p>
        <?php endif; ?>
    </div>


    <!-- IMÁGENES DEL USUARIO -->
    <div class="bg-white p-4 rounded shadow">
        <?php if ($selectedUser): ?>
            <h2 class="text-xl font-semibold mb-3">Imágenes del usuario</h2>

            <div class="grid grid-cols-2 gap-3">
            <?php foreach ($images as $img): ?>
                <div class="relative bg-gray-100 p-1 rounded shadow">
                    <img src="/uploads/<?= htmlspecialchars($img["filename"]) ?>"
                         class="h-24 w-full object-cover rounded">

                    <a href="image_delete.php?id=<?= $img["id"] ?>"
                       class="absolute top-1 right-1 bg-red-600 text-white px-2 py-1 text-xs rounded"
                       onclick="return confirm('¿Eliminar imagen?');">
                        ✖
                    </a>
                </div>
            <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>

</div>

</body>
</html>
