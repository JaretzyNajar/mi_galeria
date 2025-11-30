<?php
session_start();
session_unset();
session_destroy();

header("Location: login.php");
exit;
require __DIR__ . '/../config.php';
require_once __DIR__ . '/header.php';
?>
