<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';

if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

// cargar carpetas
$stmt = $pdo->prepare("SELECT * FROM folders WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$folders = $stmt->fetchAll();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Error al subir la imagen.";
    } else {
        $folderId = $_POST["folder_id"] !== "" ? $_POST["folder_id"] : null;

        $mime = $_FILES["image"]["type"];
        $tmp = $_FILES["image"]["tmp_name"];
        $name = bin2hex(random_bytes(16)) . "." . pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

        move_uploaded_file($tmp, __DIR__ . "/uploads/" . $name);

        $stmt = $pdo->prepare(
            "INSERT INTO images (user_id, folder_id, filename, mime_type, created_at)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->execute([$_SESSION["user_id"], $folderId, $name, $mime]);

        header("Location: /gallery.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Subir imagen</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 p-6">

<a href="/gallery.php" class="text-blue-600">← Regresar</a>

<div class="max-w-md mx-auto mt-6 bg-white p-6 shadow rounded">
    <h1 class="text-2xl font-bold mb-4">Subir imagen</h1>

    <?php if ($errors): ?>
        <div class="bg-red-100 p-2 rounded text-red-700 mb-3">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="space-y-4">

        <label class="block">Carpeta</label>
        <select name="folder_id" class="w-full border p-2 rounded">
            <option value="">(Sin carpeta)</option>
            <?php foreach ($folders as $f): ?>
                <option value="<?= $f["id"] ?>">
                    <?= htmlspecialchars($f["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="file" name="image" class="w-full" required>

        <button class="w-full bg-blue-600 text-white p-2 rounded">
            Subir
        </button>
    </form>
</div>

</body>
</html>
