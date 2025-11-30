<?php
// redirige a login o galería
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../views/header.php';

if (is_logged()) {
    header('Location: /gallery.php');
} else {
    header('Location: /login.php');
}
exit;
