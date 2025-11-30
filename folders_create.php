<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';


if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");

    if ($name === "") {
        $errors[] = "El nombre no puede estar vacío.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO folders (user_id, name) VALUES (?, ?)");
        $stmt->execute([$_SESSION["user_id"], $name]);

        header("Location: /gallery.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Nueva carpeta</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 p-6">

<a href="/gallery.php" class="text-blue-600">← Regresar</a>

<div class="max-w-md mx-auto mt-6 bg-white p-6 shadow rounded">
    <h1 class="text-2xl font-bold mb-4">Crear carpeta</h1>

    <?php if ($errors): ?>
        <div class="bg-red-100 text-red-700 p-2 mb-3 rounded">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-3">
        <input type="text" name="name"
               placeholder="Nombre de la carpeta"
               class="w-full border p-2 rounded" required>

        <button class="w-full bg-green-600 text-white p-2 rounded">
            Crear
        </button>
    </form>
</div>

</body>
</html>
