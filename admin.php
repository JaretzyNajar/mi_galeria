<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';
require_login();
if (!is_admin()) { die('Acceso denegado'); }

$stmt = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Usuarios</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-4">
  <div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-2xl font-semibold">Panel Admin</h1>
      <a href="/gallery.php" class="bg-blue-600 text-white px-3 py-2 rounded">Volver</a>
    </div>

    <div class="bg-white shadow rounded overflow-auto">
      <table class="min-w-full">
        <thead class="bg-gray-800 text-white">
          <tr>
            <th class="p-3 text-left">ID</th><th class="p-3 text-left">Usuario</th>
            <th class="p-3 text-left">Email</th><th class="p-3 text-left">Rol</th>
            <th class="p-3 text-left">Creado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($users as $u): ?>
          <tr class="border-b">
            <td class="p-3"><?=esc($u['id'])?></td>
            <td class="p-3"><?=esc($u['username'])?></td>
            <td class="p-3"><?=esc($u['email'])?></td>
            <td class="p-3"><?=esc($u['role'])?></td>
            <td class="p-3"><?=esc($u['created_at'])?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
