<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mi Aplicación</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<!-- NAVBAR SUPERIOR -->
<header class="w-full bg-white shadow mb-6">
    <div class="max-w-5xl mx-auto flex justify-between items-center p-4">

        <a href="/gallery.php" class="text-xl font-bold text-gray-800">
            📁 Gestor de Imágenes
        </a>

        <nav class="flex items-center gap-4">
<?php if (is_admin()): ?>
    <a href="/admin_users.php" class="text-blue-500">👥 Administrar usuarios</a>
<?php endif; ?>
            <?php if (is_logged()): ?>
                <span class="text-gray-600">
                    Bien venido <?= htmlspecialchars($_SESSION["user_name"] ?? "") ?>
                </span>

                <a href="/logout.php"
                   class="px-3 py-2 bg-red-600 text-white rounded shadow">
                     Cerrar sesión
                </a>
            <?php else: ?>
                <a href="/login.php"
                   class="px-3 py-2 bg-blue-600 text-white rounded shadow">
                    Iniciar sesión
                </a>
            <?php endif; ?>

        </nav>
    </div>
</header>

<div class="max-w-5xl mx-auto p-4">
