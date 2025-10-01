<?php
include("conectbd.php");
$conn = obtenerConexion();

$sql = "SELECT * FROM productos";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tienda Gamer - GameMoon</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>GameMoon</h1>
    <a href="carrito.php" class="icono-carrito">🛒 <span id="contador-carrito">0</span></a>
</header>

<main>
    <div class="contenedor-productos">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="producto">
                    <a href="producto.php?id=<?php echo $row['id']; ?>">
                        <img src="img/<?php echo strtolower($row['imagen']); ?>" alt="<?php echo $row['nombre']; ?>">
                        <h2><?php echo $row['nombre']; ?></h2>
                    </a>
                    <p class="descripcion"><?php echo $row['descripcion']; ?></p>
                    <p class="precio">$<?php echo number_format($row['precio'],2); ?></p>
                    <button class="btn btn-comprar"
                        data-id="<?php echo $row['id']; ?>"
                        data-nombre="<?php echo htmlspecialchars($row['nombre'], ENT_QUOTES); ?>"
                        data-precio="<?php echo $row['precio']; ?>"
                        data-imagen="<?php echo strtolower($row['imagen']); ?>"
                        data-descripcion="<?php echo htmlspecialchars($row['descripcion'], ENT_QUOTES); ?>"
                    >Comprar</button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#cce0ff;">No hay productos disponibles.</p>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>Diego Yahel Garcia Muciño</p>
</footer>

<script src="js/carrito.js"></script>
</body>
</html>
