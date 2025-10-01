<?php
include("conectbd.php");
$conn = obtenerConexion();

if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}

$id=intval($_GET['id']);
$sql="SELECT * FROM productos WHERE id=$id LIMIT 1";
$result=$conn->query($sql);

if (!$result || $result->num_rows==0) {
    header("Location:index.php");
    exit;
}

$producto=$result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $producto['nombre'];?> - GameMoon</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
<h1>GameMoon</h1>
<a href="carrito.php" class="icono-carrito">🛒 <span id="contador-carrito"></span></a>
</header>

<main>
<div class="detalle-producto">
    <img src="img/<?php echo strtolower($producto['imagen']); ?>" alt="<?php echo $producto['nombre']; ?>">
    <h1><?php echo $producto['nombre']; ?></h1>
    <p class="descripcion"><?php echo $producto['descripcion']; ?></p>
    <p class="precio">$<?php echo number_format($producto['precio'],2); ?></p>
    <button class="btn btn-comprar"
        data-id="<?php echo $producto['id']; ?>"
        data-nombre="<?php echo htmlspecialchars($producto['nombre'],ENT_QUOTES); ?>"
        data-precio="<?php echo $producto['precio']; ?>"
        data-imagen="<?php echo strtolower($producto['imagen']); ?>"
        data-descripcion="<?php echo htmlspecialchars($producto['descripcion'],ENT_QUOTES); ?>"
    >Comprar</button>
    <a href="index.php" class="btn btn-volver">Volver a tienda</a>
</div>
</main>

<footer>
<p>Diego Yahel Garcia Muciño</p>
</footer>

<script src="js/carrito.js"></script>
</body>
</html>
