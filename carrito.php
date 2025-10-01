<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carrito - GameMoon</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>GameMoon</h1>
    <a href="index.php" class="icono-carrito">Volver a tienda <span id="contador-carrito"></span></a>
</header>

<main>
    <div class="contenedor-productos contenedor-carrito" id="contenedor-carrito"></div>
    <div class="acciones-carrito">
        <button id="vaciar-carrito" class="btn btn-vaciar">Vaciar carrito</button>
    </div>
    <div class="acciones-carrito">
        <p id="total-general" class="total-general"></p>
    </div>
</main>

<footer>
    <p>Diego Yahel Garcia Muciño</p>
</footer>

<script src="js/carrito.js"></script>
</body>
</html>
