<?php
require_once __DIR__ . '/../config.php';

if (!is_logged() || !is_admin()) {
    header("Location: /login.php");
    exit;
}

$id = $_GET["id"] ?? null;
if (!$id) {
    die("ID no válido.");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die("Usuario no encontrado.");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $role = $_POST["role"];

    if ($email === "") {
        $errors[] = "El email no puede estar vacío.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE users SET email = ?, role = ? WHERE id = ?");
        $stmt->execute([$email, $role, $id]);

        header("Location: /admin_users.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar usuario</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6 bg-gray-50">

<?php include __DIR__ . '/header.php'; ?>

<h1 class="text-2xl mb-4 font-bold">Editar usuario</h1>

<form method="post" class="bg-white p-6 shadow rounded w-96">

    <?php if ($errors): ?>
        <div class="bg-red-200 text-red-700 p-2 mb-3 rounded">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>"
           class="w-full p-2 border rounded mb-3">

    <label>Rol</label>
    <select name="role" class="w-full p-2 border rounded mb-3">
        <option value="user" <?= $user["role"] === "user" ? "selected" : "" ?>>Usuario</option>
        <option value="admin" <?= $user["role"] === "admin" ? "selected" : "" ?>>Admin</option>
    </select>

    <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">Guardar cambios</button>
</form>

</body>
</html>
