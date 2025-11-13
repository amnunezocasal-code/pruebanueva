<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tienda Virtual</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>🛍️ Bienvenido a la Tienda Virtual</h1>

<div class="productos">
<?php
$result = $conn->query("SELECT * FROM producto");
while($row = $result->fetch_assoc()){
    echo "<div class='card'>
            <h3>".$row['nombre']."</h3>
            <p>".$row['descripcion']."</p>
            <p><strong>$".$row['precio']."</strong></p>
            <form action='carrito.php' method='POST'>
                <input type='hidden' name='id_producto' value='".$row['id_producto']."'>
                <button type='submit' name='agregar'>Agregar al carrito</button>
            </form>
          </div>";
}
?>
</div>

</body>
</html>