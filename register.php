<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';

if (is_logged()) {
    header('Location: /gallery.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($username) < 3) $errors[] = 'Usuario mínimo 3 caracteres.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email no válido.';
    if (strlen($password) < 6) $errors[] = 'Contraseña mínimo 6 caracteres.';

    if (empty($errors)) {
        // comprobar duplicados
        $s = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $s->execute([$username, $email]);
        if ($s->fetch()) {
            $errors[] = 'Usuario o correo ya registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username,email,password_hash) VALUES (?, ?, ?)');
            $ins->execute([$username, $email, $hash]);
            header('Location: /login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registro - Mi Galería</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="bg-white p-6 rounded shadow w-full max-w-md">
    <h1 class="text-2xl font-semibold mb-4">Crear cuenta</h1>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 text-red-700 bg-red-50 p-3 rounded">
        <?php foreach ($errors as $e) echo '<div>'.esc($e).'</div>'; ?>
      </div>
    <?php endif; ?>
    <form method="post" class="space-y-3">
      <input name="username" placeholder="Usuario" required class="w-full p-2 border rounded" value="<?=esc($_POST['username'] ?? '')?>">
      <input name="email" type="email" placeholder="Correo" required class="w-full p-2 border rounded" value="<?=esc($_POST['email'] ?? '')?>">
      <input name="password" type="password" placeholder="Contraseña" required class="w-full p-2 border rounded">
      <button class="w-full bg-green-600 text-white py-2 rounded">Registrar</button>
    </form>
    <p class="mt-4 text-sm text-gray-600">¿Ya tienes cuenta? <a href="/login.php" class="text-blue-600">Entrar</a></p>
  </div>
</body>
</html>
