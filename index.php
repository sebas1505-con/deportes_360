<?php
// index.php

$page = isset($_GET['page']) ? $_GET['page'] : 'inicio';

// Rutas disponibles
$rutas = [
    "inicio" => "vista/index.php",
    "login" => "vista/login.php",
    "registro" => "vista/crear-cuenta.php",
    "productos" => "vista/productos.php",
    "carrito" => "vista/carrito.php",
    "admin" => "vista/admin.php"
];

if (array_key_exists($page, $rutas)) {
    include $rutas[$page];
} else {
    include "vista/404.html";
}
?>
