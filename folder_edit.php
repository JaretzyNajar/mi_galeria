<?php
require_once __DIR__ . '/../config.php';

if (!is_logged()) {
    header("Location: /login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Carpeta no especificada.");
}

$folderId = intval($_GET["id"]);

// verificar carpeta
$stmt = $pdo->prepare("SELECT * FROM folders WHERE id = ?");
$stmt->execute([$folderId]);
$folder = $stmt->fetch();

if (!$folder) {
    die("La carpeta no existe.");
}

// evitar que un usuario modifique carpetas ajenas
if (!is_admin() && $folder["user_id"] != $_SESSION["user_id"]) {
    die("No tienes permisos para editar esta carpeta.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);

    $stmt = $pdo->prepare("UPDATE folders SET name = ? WHERE id = ?");
    $stmt->execute([$name, $folderId]);

    header("Location: /gallery.php?folder={$folderId}");
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Renombrar carpeta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h1 class="text-2xl font-bold mb-4">Renombrar carpeta</h1>

<form method="post" class="bg-white p-4 rounded shadow max-w-md">

    <label>Nuevo nombre:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($folder["name"]) ?>"
           class="w-full border p-2 rounded mb-3" required>

    <button class="bg-blue-600 text-white px-3 py-2 rounded">Guardar</button>
</form>

</body>
</html>
