<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';

// si ya está logueado, redirigir
if (is_logged()) {
    header('Location: /gallery.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Ingresa correo y contraseña.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Correo o contraseña incorrectos.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: /gallery.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Mi Galería</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="bg-white p-6 rounded shadow w-full max-w-md">
    <h1 class="text-2xl font-semibold mb-4">Iniciar sesión</h1>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 text-red-700 bg-red-50 p-3 rounded">
        <?php foreach ($errors as $e) echo '<div>'.esc($e).'</div>'; ?>
      </div>
    <?php endif; ?>
    <form method="post" class="space-y-3">
      <input name="email" type="email" placeholder="Correo" required class="w-full p-2 border rounded" value="<?=esc($_POST['email'] ?? '')?>">
      <input name="password" type="password" placeholder="Contraseña" required class="w-full p-2 border rounded">
      <button class="w-full bg-blue-600 text-white py-2 rounded">Entrar</button>
    </form>
    <p class="mt-4 text-sm text-gray-600">¿No tienes cuenta? <a href="/register.php" class="text-blue-600">Regístrate</a></p>
  </div>
</body>
</html>
