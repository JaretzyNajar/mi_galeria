<?php
require_once __DIR__ . '/../config.php';

if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Imagen no especificada.");
}

$imageId = intval($_GET["id"]);

// Obtener la imagen
$stmt = $pdo->prepare("SELECT * FROM images WHERE id = ?");
$stmt->execute([$imageId]);
$image = $stmt->fetch();

if (!$image) {
    die("La imagen no existe.");
}

// Permisos: el usuario solo puede editar sus imágenes
if (!is_admin() && $image["user_id"] != $_SESSION["user_id"]) {
    die("No tienes permiso para editar esta imagen.");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newName = trim($_POST["new_name"]);

    if ($newName === "") {
        $errors[] = "El nombre no puede estar vacío.";
    } else {
        // Asegurarnos de que la extensión no se cambie
        $extension = pathinfo($image["filename"], PATHINFO_EXTENSION);

        // Nuevo nombre + misma extensión
        $newFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $newName) . "." . $extension;

        // Rutas
        $oldPath = __DIR__ . "/uploads/" . $image["filename"];
        $newPath = __DIR__ . "/uploads/" . $newFilename;

        // Renombrar archivo físico
        if (!rename($oldPath, $newPath)) {
            $errors[] = "No se pudo renombrar el archivo en el servidor.";
        } else {
            // Actualizar la base de datos
            $stmt = $pdo->prepare("UPDATE images SET filename = ? WHERE id = ?");
            $stmt->execute([$newFilename, $imageId]);

            header("Location: /gallery.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Renombrar imagen</title>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-2xl font-bold mb-4">Renombrar imagen</h1>

<div class="bg-white p-4 rounded shadow max-w-md">

    <?php if ($errors): ?>
        <div class="bg-red-100 p-2 rounded text-red-700 mb-3">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <label class="block mb-2">Nuevo nombre:</label>

        <input type="text" name="new_name"
               value="<?= htmlspecialchars(pathinfo($image["filename"], PATHINFO_FILENAME)) ?>"
               class="w-full border p-2 rounded mb-3">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Guardar
        </button>

        <a href="/gallery.php" class="ml-2 text-gray-600 hover:underline">
            Cancelar
        </a>
    </form>
</div>

</body>
</html>
