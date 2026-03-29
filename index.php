<?php
// Comprobar que al menos sea la familia 8
if (PHP_MAJOR_VERSION < 8) {
    die("Error: Este proyecto requiere PHP 8 o superior. Tu versión es " . PHP_VERSION);
}

// Opcional: Si quieres ser más específico con el 8.0 pero permitir versiones superiores
if (version_compare(PHP_VERSION, '8.0.0', '<')) {
    die("Error: Necesitas al menos PHP 8.0.0. Tu versión es " . PHP_VERSION);
}

echo "<h1>¡Éxito! Tu entorno PHP " . PHP_VERSION . " es compatible.</h1>";
