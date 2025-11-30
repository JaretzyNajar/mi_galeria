<?php
// helpers.php - utilidades pequeñas

if (!function_exists('esc')) {
    function esc($v) {
        return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
    }
}
